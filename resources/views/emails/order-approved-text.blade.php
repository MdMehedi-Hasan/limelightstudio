প্রিয় {!! $order->name !!},

আপনার পেমেন্ট নিশ্চিত হয়েছে। ধন্যবাদ!
প্যাকেজ: {!! $order->package_name !!}
অর্ডার আইডি: {!! $order->code !!}

@if($attached)
আপনার প্রিসেট এই ইমেইলের সাথে ZIP ফাইল হিসেবে দেওয়া আছে।
@endif
ডাউনলোড লিংক ({!! $days !!} দিন কাজ করবে): {!! $link !!}

লাইসেন্স: {!! \App\Services\PresetZip::LICENSE_BN !!}

— Limelight Studio
