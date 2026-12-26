<?php

namespace App\Http\Controllers;

use App\Mail\BookingEnquiry;
use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Book a date form: saved as an enquiry in the admin panel and emailed to the studio. */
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

        $enquiry = Enquiry::create([
            'code' => Enquiry::newCode(),
            'name' => mb_substr($name, 0, 120),
            'phone' => $phone,
            'email' => $email !== '' ? mb_substr($email, 0, 190) : null,
            'event_date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : null,
            'package' => mb_substr((string) $request->input('pkg'), 0, 120) ?: null,
            'message' => mb_substr((string) $request->input('msg'), 0, 2000) ?: null,
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        // The enquiry is already saved, so a mail hiccup must not lose the customer: log it and still say OK.
        try {
            Mail::to(Setting::get('admin_email'))->send(new BookingEnquiry($enquiry->toMailArray()));
        } catch (Throwable $e) {
            Log::error('Booking email failed for '.$enquiry->code.': '.$e->getMessage());
        }

        return response()->json(['ok' => true, 'bookingId' => $enquiry->code]);
    }
}
