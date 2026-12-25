<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();          // pro60, sk8, bundle — used by the site and GA4 item_id
            $table->string('name_en');                     // used in emails, admin and GA4 item_name
            $table->string('name_bn');                     // shown on the presets page
            $table->string('subtitle_bn')->nullable();
            $table->unsignedInteger('price');              // taka
            $table->unsignedInteger('old_price')->nullable();
            $table->json('features')->nullable();          // list of Bangla bullet lines
            $table->string('group_label', 80);             // Lightroom group name prefix inside the personal ZIP
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
