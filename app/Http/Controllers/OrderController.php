<?php

namespace App\Http\Controllers;

use App\Mail\NewOrderAdmin;
use App\Models\Order;
use App\Models\Package;
use App\Models\Setting;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Preset checkout in one step: the buyer sends the money first, then submits one form with their details,
 * payment method, sender and TrxID (+ optional screenshot). The order is saved only when all of it is valid.
 * Errors come back as {ok:false, errors:{field: message}} so the page can show them under each field.
 */
class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        if ($request->filled('website')) {               // honeypot
            return response()->json(['ok' => true, 'orderId' => 'LL000000-0000']);
        }

        if (! $request->has('trxId')) {                  // a page opened before this version, still on the old steps
            return $this->fail(['form' => 'পেজটি রিফ্রেশ করে আবার চেষ্টা করুন।']);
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
        $errors += $this->paymentErrors($request);
        if ($errors) {
            return $this->fail($errors);
        }

        $code = Order::newCode();
        try {
            $order = Order::create([
                'code' => $code,
                'package_id' => $package->id,
                'package_name' => $package->name_en,
                'amount' => $package->price,
                'name' => mb_substr($name, 0, 120),
                'email' => mb_substr($email, 0, 190),
                'phone' => $phone,
                'status' => 'pending',
                'paid_at' => now(),
                'ip' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
            ] + $this->paymentData($request, $code));
        } catch (UniqueConstraintViolationException) {    // the same TrxID arrived twice at the same moment
            return $this->fail(['trxId' => 'এই TrxID দিয়ে আগেই অর্ডার করা হয়েছে।']);
        }
        $this->notifyStudio($order);

        return response()->json(['ok' => true, 'orderId' => $order->code, 'amount' => $order->amount]);
    }

    /** Only for orders saved as "unpaid" by the earlier two-step checkout, so those buyers can still finish. */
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

        $order->update($this->paymentData($request, $order->code) + ['status' => 'pending', 'paid_at' => now(), 'pay_token' => null]);
        $this->notifyStudio($order);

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

    /** Checked payment fields, with the screenshot (if any) stored on disk. */
    private function paymentData(Request $request, string $code): array
    {
        $method = $request->input('method');
        $trx = Str::upper(preg_replace('/\s+/', '', (string) $request->input('trxId')));
        $sender = $method === 'Bank' ? trim((string) $request->input('sender')) : $this->phone($request->input('sender'));

        $path = null;
        if ($request->filled('file')) {
            $mime = (string) $request->input('mime');
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime];
            $path = 'screenshots/'.now()->format('Y/m').'/'.$code.'_'.preg_replace('/[^A-Z0-9\-]/', '-', $trx).'.'.$ext;
            Storage::disk('local')->put($path, base64_decode((string) $request->input('file'), true));
        }

        return ['method' => $method, 'sender' => mb_substr($sender, 0, 120), 'trx_id' => $trx, 'screenshot_path' => $path];
    }

    private function notifyStudio(Order $order): void
    {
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
