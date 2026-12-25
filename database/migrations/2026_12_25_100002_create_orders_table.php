<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();                 // LL241225-AB12
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->string('package_name');                       // snapshot at order time
            $table->unsignedInteger('amount');                    // taka, snapshot at order time
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20);
            $table->string('method', 10);                         // bKash | Nagad | Bank
            $table->string('sender', 120);
            $table->string('trx_id', 40)->unique();
            $table->string('screenshot_path');
            $table->string('status', 10)->default('pending')->index(); // pending | approved | rejected
            $table->text('note')->nullable();                     // admin note (sent to buyer on reject)
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('delivered_at')->nullable();        // when the preset email went out
            $table->timestamp('download_expires_at')->nullable();
            $table->unsignedSmallInteger('download_count')->default(0);
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
