<?php

namespace App\Http\Controllers;

use App\Mail\NewOrderAdmin;
use App\Models\Order;
use App\Models\Package;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Preset checkout in two steps:
 *   1. store(): name, mobile, email, package → order saved as "unpaid", buyer gets an Order ID
 *      to write in the bKash / Nagad reference.
 *   2. pay():   method, sender, TrxID (+ optional screenshot) → order becomes "pending" and the studio is emailed.
 * Errors come back as {ok:false, errors:{field: message}} so the page can show them under each field.
 */
class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        if ($request->filled('website')) {               // honeypot
            return response()->json(['ok' => true, 'orderId' => 'LL000000-0000', 'token' => Str::random(40)]);
        }

        $name = trim((string) $request->input('name'));
        $email = Str::lower(trim((string) $request->input('email')));
        $phone = $this->phone($request->input('phone'));
        $package = Package::active()->where('slug', $request->input('package'))->first();

        $errors = [];
        if (! $package) {
            $errors['package'] = 'প্যাকেজ বেছে নিন।';
        }
        if (mb_strlen($name) < 2) {
            $errors['name'] = 'আপনার নাম লিখুন।';
        }
        if (! preg_match('/^01\d{9}$/', $phone)) {
            $errors['phone'] = 'সঠিক মোবাইল নম্বর দিন, যেমন 01712345678।';
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'সঠিক ইমেইল দিন, যেমন name@gmail.com।';
        }
        if ($errors) {
            return $this->fail($errors);
        }

        // A page loaded before the two-step change still sends everything at once: check payment first, then save.
        $legacy = $request->filled('trxId');
        if ($legacy && ($payErrors = $this->paymentErrors($request))) {
            return $this->fail($payErrors);
        }

        $token = Str::random(40);
        $order = Order::create([
            'code' => Order::newCode(),
            'package_id' => $package->id,
            'package_name' => $package->name_en,
            'amount' => $package->price,
            'name' => mb_substr($name, 0, 120),
            'email' => mb_substr($email, 0, 190),
            'phone' => $phone,
            'status' => 'unpaid',
            'pay_token' => hash('sha256', $token),
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        if ($legacy) {
            $this->applyPayment($order, $request);
        }

        return response()->json([
            'ok' => true,
            'orderId' => $order->code,
            'token' => $token,
            'amount' => $order->amount,
        ]);
    }

    public function pay(Request $request, Order $order): JsonResponse
    {
        $token = (string) $request->input('token');
        if ($token === '' || ! $order->pay_token || ! hash_equals($order->pay_token, hash('sha256', $token))) {
            return $this->fail(['form' => 'অর্ডারটি খুঁজে পাওয়া যায়নি। পেজটি রিফ্রেশ করে আবার অর্ডার করুন।']);
        }
        if ($order->status !== 'unpaid') {
            return response()->json(['ok' => true, 'orderId' => $order->code, 'already' => true]);
        }
        if ($errors = $this->paymentErrors($request, $order)) {
            return $this->fail($errors);
        }

        $this->applyPayment($order, $request);

        return response()->json(['ok' => true, 'orderId' => $order->code]);
    }

    /** Field => message for the payment step; empty when everything is fine. */
    private function paymentErrors(Request $request, ?Order $order = null): array
    {
        $method = $request->input('method');
        $bank = $method === 'Bank';
        $trx = Str::upper(preg_replace('/\s+/', '', (string) $request->input('trxId')));
        $sender = $bank ? trim((string) $request->input('sender')) : $this->phone($request->input('sender'));

        $errors = [];
        if (! in_array($method, Order::METHODS, true)) {
            $errors['method'] = 'কোথা থেকে টাকা পাঠিয়েছেন সেটি বেছে নিন।';
        }
        if ($bank ? mb_strlen($sender) < 3 : ! preg_match('/^01\d{9}$/', $sender)) {
            $errors['sender'] = $bank ? 'যে অ্যাকাউন্ট থেকে পাঠিয়েছেন তার নাম বা নম্বর দিন।' : 'যে নম্বর থেকে টাকা পাঠিয়েছেন সেটি দিন, যেমন 01712345678।';
        }
        $trxOk = $bank ? preg_match('/^[A-Z0-9\-\/]{4,30}$/', $trx) : preg_match('/^[A-Z0-9]{8,12}$/', $trx);
        if (! $trxOk) {
            $errors['trxId'] = $bank ? 'ব্যাংকের ট্রানজেকশন / রেফারেন্স নম্বর দিন।' : 'TrxID সঠিক নয়। bKash/Nagad মেসেজে ৮–১২ অক্ষরের TrxID থাকে, যেমন 9KJ4XQ2B7M।';
        } elseif (Order::where('trx_id', $trx)->when($order, fn ($q) => $q->whereKeyNot($order->id))->exists()) {
            $errors['trxId'] = 'এই TrxID দিয়ে আগেই অর্ডার করা হয়েছে।';
        }

        if ($request->filled('file')) {                   // screenshot is optional, but must be a real image if sent
            $bytes = base64_decode((string) $request->input('file'), true);
            if (! $bytes || ! preg_match('#^image/(jpeg|png|webp)$#', (string) $request->input('mime')) || @getimagesizefromstring($bytes) === false) {
                $errors['file'] = 'শুধু ছবি (স্ক্রিনশট) দিন।';
            } elseif (strlen($bytes) > 5 * 1024 * 1024) {
                $errors['file'] = 'ছবিটি ৫ MB-এর বেশি।';
            }
        }

        return $errors;
    }

    private function applyPayment(Order $order, Request $request): void
    {
        $method = $request->input('method');
        $trx = Str::upper(preg_replace('/\s+/', '', (string) $request->input('trxId')));
        $sender = $method === 'Bank' ? trim((string) $request->input('sender')) : $this->phone($request->input('sender'));

        $path = null;
        if ($request->filled('file')) {
            $mime = (string) $request->input('mime');
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime];
            $path = 'screenshots/'.now()->format('Y/m').'/'.$order->code.'_'.preg_replace('/[^A-Z0-9\-]/', '-', $trx).'.'.$ext;
            Storage::disk('local')->put($path, base64_decode((string) $request->input('file'), true));
        }

        $order->update([
            'method' => $method,
            'sender' => mb_substr($sender, 0, 120),
            'trx_id' => $trx,
            'screenshot_path' => $path,
            'status' => 'pending',
            'paid_at' => now(),
            'pay_token' => null,
        ]);

        try {
            Mail::to(Setting::get('admin_email'))->send(new NewOrderAdmin($order));
        } catch (Throwable $e) {
            Log::error('Admin order email failed for '.$order->code.': '.$e->getMessage()); // order is saved anyway
        }
    }

    private function phone($v): string
    {
        $en = strtr((string) $v, ['০' => '0', '১' => '1', '২' => '2', '৩' => '3', '৪' => '4', '৫' => '5', '৬' => '6', '৭' => '7', '৮' => '8', '৯' => '9']);
        $p = preg_replace('/[\s\-()]/', '', $en);

        return preg_replace('/^(\+?88|0088)0/', '0', $p);
    }

    private function fail(array $errors): JsonResponse
    {
        return response()->json(['ok' => false, 'errors' => $errors, 'error' => reset($errors)], 422);
    }
}
