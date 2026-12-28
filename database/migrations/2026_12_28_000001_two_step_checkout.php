<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Two-step checkout: an order is created first (status "unpaid") and the payment
 * details come later, so method / sender / TrxID / screenshot can be empty for a while.
 * The screenshot is now optional for good.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('method', 10)->nullable()->change();
            $table->string('sender', 120)->nullable()->change();
            $table->string('trx_id', 40)->nullable()->change();      // unique index stays; NULLs don't clash
            $table->string('screenshot_path')->nullable()->change();
            $table->string('pay_token', 64)->nullable()->after('status'); // lets only the buyer's browser submit payment
            $table->timestamp('paid_at')->nullable()->after('pay_token');  // when the buyer sent payment details
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['pay_token', 'paid_at']);
        });
    }
};
