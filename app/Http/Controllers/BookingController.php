<?php

namespace App\Http\Controllers;

use App\Mail\BookingEnquiry;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/** Book a date form: details only go to the studio email (nothing is stored). */
class BookingController extends Controller
{
    public function store(Request $request)
    {
        if ($request->filled('website')) {               // honeypot
            return response()->json(['ok' => true, 'bookingId' => 'BK-0']);
        }

        $name = trim((string) $request->input('name'));
        $phone = preg_replace('/[\s-]/', '', (string) $request->input('phone'));
        $phone = preg_replace('/^\+?880/', '0', $phone);
        $email = trim((string) $request->input('email'));
        $date = (string) $request->input('date');

        if (mb_strlen($name) < 2) {
            return response()->json(['ok' => false, 'error' => 'Please enter your name.'], 422);
        }
        if (! preg_match('/^01\d{9}$/', $phone)) {
            return response()->json(['ok' => false, 'error' => 'Please enter a valid phone number.'], 422);
        }
        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['ok' => false, 'error' => 'Please enter a valid email.'], 422);
        }

        $b = [
            'id' => 'BK'.now('Asia/Dhaka')->format('ymd').'-'.Str::upper(Str::random(4)),
            'name' => mb_substr($name, 0, 120),
            'phone' => $phone,
            'email' => $email,
            'date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : '',
            'pkg' => mb_substr((string) $request->input('pkg'), 0, 120),
            'msg' => mb_substr((string) $request->input('msg'), 0, 2000),
        ];

        try {
            Mail::to(Setting::get('admin_email'))->send(new BookingEnquiry($b));
        } catch (Throwable $e) {
            Log::error('Booking email failed: '.$e->getMessage());

            return response()->json(['ok' => false, 'error' => 'Could not send right now.'], 500);
        }

        return response()->json(['ok' => true, 'bookingId' => $b['id']]);
    }
}
