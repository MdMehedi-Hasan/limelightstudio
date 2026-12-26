<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();                 // BK261227-AB12
            $table->string('name', 120);
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->date('event_date')->nullable();
            $table->string('package', 120)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 12)->default('new')->index(); // new | contacted | booked | closed
            $table->text('admin_note')->nullable();               // private, never sent to the customer
            $table->timestamp('contacted_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
