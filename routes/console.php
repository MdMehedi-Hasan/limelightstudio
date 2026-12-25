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
