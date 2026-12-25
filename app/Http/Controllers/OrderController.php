<?php

namespace App\Http\Controllers;

use App\Mail\NewOrderAdmin;
use App\Models\Order;
use App\Models\Package;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/** Receives preset orders from the presets page (same JSON the Apps Script used to get). */
class OrderController extends Controller
{
    public function store(Request $request)
    {
        $fail = fn (string $msg) => response()->json(['ok' => false, 'error' => $msg], 422);

        if ($request->filled('website')) {               // honeypot
            return response()->json(['ok' => true, 'orderId' => 'LL000000-0000']);
        }

        $method = in_array($request->input('method'), Order::METHODS, true) ? $request->input('method') : 'bKash';
        $trx = Str::upper(preg_replace('/\s+/', '', (string) $request->input('trxId')));
        $email = Str::lower(trim((string) $request->input('email')));
        $name = trim((string) $request->input('name'));
        $phone = preg_replace('/[\s-]/', '', (string) $request->input('phone'));
        $sender = trim((string) $request->input('sender'));

        $package = Package::active()->where('slug', $request->input('package'))->first();
        if (! $package) {
            return $fail('Package pawa jay ni.');
        }
        if (mb_strlen($name) < 2 || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $fail('Nam ar sothik email din.');
        }
        if (! preg_match('/^01\d{9}$/', $phone)) {
            return $fail('সঠিক মোবাইল নম্বর দিন।');
        }
        if (mb_strlen($sender) < 3) {
            return $fail('যে নম্বর/অ্যাকাউন্ট থেকে টাকা পাঠিয়েছেন সেটি দিন।');
        }
        $trxOk = $method === 'Bank' ? preg_match('/^[A-Z0-9\-\/]{4,30}$/', $trx) : preg_match('/^[A-Z0-9]{8,12}$/', $trx);
        if (! $trxOk) {
            return $fail('TrxID / reference number ta sothik na.');
        }
        if (Order::where('trx_id', $trx)->exists()) {
            return $fail('Ei TrxID diye age order kora hoyeche.');
        }

        $mime = (string) $request->input('mime');
        $bytes = base64_decode((string) $request->input('file'), true);
        if (! $bytes || ! preg_match('#^image/(jpeg|png|webp)$#', $mime) || @getimagesizefromstring($bytes) === false) {
            return $fail('Payment screenshot upload korun.');
        }
        if (strlen($bytes) > 5 * 1024 * 1024) {
            return $fail('Screenshot 5 MB er beshi.');
        }

        $code = Order::newCode();
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime];
        $path = 'screenshots/'.now()->format('Y/m').'/'.$code.'_'.preg_replace('/[^A-Z0-9\-]/', '-', $trx).'.'.$ext;
        Storage::disk('local')->put($path, $bytes);

        $order = Order::create([
            'code' => $code,
            'package_id' => $package->id,
            'package_name' => $package->name_en,
            'amount' => $package->price,
            'name' => mb_substr($name, 0, 120),
            'email' => $email,
            'phone' => $phone,
            'method' => $method,
            'sender' => mb_substr($sender, 0, 120),
            'trx_id' => $trx,
            'screenshot_path' => $path,
            'status' => 'pending',
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        try {
            Mail::to(Setting::get('admin_email'))->send(new NewOrderAdmin($order));
        } catch (Throwable $e) {
            Log::error('Admin order email failed for '.$code.': '.$e->getMessage()); // order is saved anyway
        }

        return response()->json(['ok' => true, 'orderId' => $code]);
    }
}
