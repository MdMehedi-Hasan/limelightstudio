<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

// Create or reset an admin login:  php artisan admin:create you@example.com
Artisan::command('admin:create {email} {--name=Admin}', function (string $email) {
    $password = $this->secret('Password (min 8 characters)');
    if (! $password || strlen($password) < 8) {
        $this->error('Password must be at least 8 characters.');

        return 1;
    }
    $user = User::updateOrCreate(['email' => strtolower($email)], [
        'name' => $this->option('name'),
        'password' => Hash::make($password),
    ]);
    $this->info(($user->wasRecentlyCreated ? 'Created' : 'Updated').' admin: '.$user->email);
})->purpose('Create or reset an admin login');

// Import old orders from the Google Sheet era (one-off). The JSON file lives only on the server, never in git:
//   php artisan orders:import /path/to/orders.json
// Each item: time ("12/25/2026 9:49:19", Dhaka time), code, name, email, phone, package (English name), amount,
// method, sender, trx, screenshot (Drive URL), status (Approved|Rejected|Pending), note, link_sent. Safe to re-run.
Artisan::command('orders:import {file}', function (string $file) {
    $rows = json_decode((string) @file_get_contents($file), true);
    if (! is_array($rows)) {
        $this->error('Could not read JSON from '.$file);

        return 1;
    }
    $phone = function ($v) {
        $d = preg_replace('/\D/', '', (string) $v);

        return (strlen($d) === 10 && $d[0] === '1') ? '0'.$d : $d;
    };
    $made = 0;
    foreach ($rows as $r) {
        if (\App\Models\Order::where('code', $r['code'])->orWhere('trx_id', $r['trx'])->exists()) {
            $this->line('skip (already there): '.$r['code']);

            continue;
        }
        $pkg = \App\Models\Package::where('name_en', $r['package'])->first();
        if (! $pkg) {
            $this->error('Unknown package for '.$r['code'].': '.$r['package']);

            continue;
        }
        $at = \Illuminate\Support\Carbon::createFromFormat('n/j/Y G:i:s', $r['time'], 'Asia/Dhaka')->utc();
        $status = strtolower($r['status'] ?: 'pending');
        $note = trim(($r['note'] ?? '').' · Imported from the Google Sheet'.($status === 'approved' ? '; buyer was given Google Drive access' : ''), ' ·');
        $o = new \App\Models\Order([
            'code' => $r['code'], 'package_id' => $pkg->id, 'package_name' => $pkg->name_en, 'amount' => (int) $r['amount'],
            'name' => $r['name'], 'email' => strtolower(trim($r['email'])), 'phone' => $phone($r['phone']),
            'method' => $r['method'], 'sender' => $r['method'] === 'Bank' ? (string) $r['sender'] : $phone($r['sender']),
            'trx_id' => strtoupper(trim($r['trx'])), 'screenshot_path' => $r['screenshot'], 'status' => $status, 'note' => $note,
            'approved_at' => $status === 'approved' ? $at : null, 'rejected_at' => $status === 'rejected' ? $at : null,
            'delivered_at' => $status === 'approved' ? $at : null,
        ]);
        $o->created_at = $at;
        $o->updated_at = $at;
        $o->save();
        $made++;
        $this->info("imported {$o->code} ({$status})");
    }
    $this->info("Done: {$made} imported.");
})->purpose('Import old orders from the Google Sheet (JSON export)');
