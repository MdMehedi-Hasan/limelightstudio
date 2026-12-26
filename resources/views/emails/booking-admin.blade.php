@extends('emails.layout', ['title' => 'নতুন বুকিং এনকোয়ারি'])
@section('body')
<x-mail.p>Website er Book a date form theke notun booking esheche. Druto jogajog korun.</x-mail.p>
<x-mail.table :rows="$rows" />
<x-mail.button :href="'https://wa.me/'.$wa" full>WhatsApp e message din</x-mail.button>
<x-mail.p><a href="tel:{{ $b['phone'] }}" style="color:#8a1c2c">Call: {{ $b['phone'] }}</a> · <a href="{{ $admin }}" style="color:#8a1c2c">Open in admin panel</a></x-mail.p>
@endsection
