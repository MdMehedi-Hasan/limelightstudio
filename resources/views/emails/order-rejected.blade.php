@extends('emails.layout', ['title' => 'পেমেন্ট যাচাই করা যায়নি'])
@section('body')
<x-mail.p>প্রিয় {{ $order->name }},</x-mail.p>
<x-mail.p>দুঃখিত, আপনার অর্ডারের পেমেন্ট আমরা যাচাই করতে পারিনি।</x-mail.p>
<x-mail.table :rows="array_merge([['অর্ডার আইডি', $order->code], ['প্যাকেজ', $order->package_name], ['TrxID / Ref', $order->trx_id]], $order->note ? [['কারণ', $order->note]] : [])" />
<x-mail.p>কোনো ভুল হয়ে থাকলে আমাদের সাথে যোগাযোগ করুন — আমরা দ্রুত ঠিক করে দেব।</x-mail.p>
<x-mail.button href="https://www.facebook.com/limelightsk">Facebook-এ মেসেজ দিন</x-mail.button>
@endsection
