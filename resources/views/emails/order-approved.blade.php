@extends('emails.layout', ['title' => 'আপনার প্রিসেট তৈরি! 🎉'])
@section('body')
<x-mail.p>প্রিয় {{ $order->name }},</x-mail.p>
<x-mail.p>আপনার পেমেন্ট নিশ্চিত হয়েছে। Limelight Studio-র প্রিসেট বেছে নেওয়ার জন্য ধন্যবাদ!</x-mail.p>
<x-mail.table :rows="[['অর্ডার আইডি', $order->code], ['প্যাকেজ', $order->package_name], ['মূল্য', '৳'.$order->amount]]" />
@if($attached)
<x-mail.p>📎 আপনার নামে তৈরি প্রিসেট এই ইমেইলের সাথে <b>ZIP ফাইল</b> হিসেবে দেওয়া আছে।</x-mail.p>
@endif
<x-mail.button :href="$link" full>প্রিসেট ডাউনলোড করুন</x-mail.button>
<x-mail.p><span style="font-size:13.5px;color:#7a6a6c">এই লিংকটি শুধু আপনার জন্য, {{ $days }} দিন পর্যন্ত কাজ করবে।</span></x-mail.p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:6px 0 18px"><tr><td style="padding:16px 18px;background:#fbf7f1;border-left:3px solid #c9a24a;font-family:'Hind Siliguri','Noto Sans Bengali',Arial,sans-serif;font-size:14px;line-height:1.7;color:#2b1a1d">
 <b>Lightroom-এ ইমপোর্ট করবেন যেভাবে</b><br>
 ১. ZIP ফাইলটি ডাউনলোড করে আনজিপ করুন।<br>
 ২. Lightroom-এ Presets প্যানেলে গিয়ে <b>Import Presets</b> বেছে নিন।<br>
 ৩. ফাইলগুলো সিলেক্ট করুন — প্রিসেট আপনার নামে একটি গ্রুপে দেখাবে।
</td></tr></table>
<p style="margin:0 0 16px;font-size:12.5px;line-height:1.6;color:#7a6a6c">লাইসেন্স: {{ \App\Services\PresetZip::LICENSE_BN }}</p>
@endsection
