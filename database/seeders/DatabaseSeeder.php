<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Creates the three preset packages from the old static site. Safe to run again: it won't overwrite edits. */
    public function run(): void
    {
        $packages = [
            [
                'slug' => 'pro60', 'sort' => 1, 'group_label' => 'Limelight 60+',
                'name_en' => '60+ Professional Tuned Presets',
                'name_bn' => '৬০+ প্রফেশনালি টিউনড প্রিসেট',
                'subtitle_bn' => 'ওয়েডিং ফটোর জন্য সম্পূর্ণ কালার গ্রেডিং কালেকশন',
                'price' => 499, 'old_price' => null, 'is_featured' => false,
                'features' => ['৬০+ প্রফেশনাল ওয়েডিং কালার গ্রেডিং প্রিসেট', 'Adobe Lightroom Mobile ও Desktop সাপোর্ট', 'ইনস্টল করেই ব্যবহারের উপযোগী'],
            ],
            [
                'slug' => 'sk8', 'sort' => 2, 'group_label' => 'Limelight SK Signature',
                'name_en' => '8+ SK Signature Presets',
                'name_bn' => '৮+ SK সিগনেচার প্রিসেট',
                'subtitle_bn' => 'বিশেষভাবে বাছাই করা সিগনেচার লুক',
                'price' => 499, 'old_price' => null, 'is_featured' => false,
                'features' => ['৮+ SK সিগনেচার প্রিসেট', 'ওয়েডিং ফটোর জন্য আলাদা স্টাইলের লুক', 'ইনস্টল করেই ব্যবহারের উপযোগী'],
            ],
            [
                'slug' => 'bundle', 'sort' => 3, 'group_label' => 'Limelight Bundle',
                'name_en' => 'Full Bundle (both collections)',
                'name_bn' => 'ফুল বান্ডেল (দুই কালেকশন)',
                'subtitle_bn' => 'দুই কালেকশন একসাথে, ২৯৯ টাকা সাশ্রয়',
                'price' => 699, 'old_price' => 998, 'is_featured' => true,
                'features' => ['৬০+ প্রফেশনাল প্রিসেট ও ৮+ SK সিগনেচার প্রিসেট', 'দুই কালেকশনের সব প্রিসেট একসাথে', 'আলাদা কিনলে ৳৯৯৮, বান্ডেলে মাত্র ৳৬৯৯'],
            ],
        ];

        foreach ($packages as $p) {
            Package::firstOrCreate(['slug' => $p['slug']], $p);
        }
    }
}
