@extends('emails.layout', ['title' => 'নতুন প্রিসেট অর্ডার'])
@section('body')
<x-mail.p>Admin panel e Approve korar age bKash/Nagad app ba bank statement e TrxID, amount ar sender mil kore nin.</x-mail.p>
<x-mail.table :rows="[
  ['Order ID', $order->code], ['Name', $order->name], ['Email', $order->email], ['Phone', $order->phone],
  ['Package', $order->package_name], ['Amount', $order->amount.' Tk'], ['Method', $order->method],
  ['Sender', $order->sender], ['TrxID / Ref', $order->trx_id],
]" />
<x-mail.button :href="route('admin.orders.show', $order)" full>Admin panel e order dekhun</x-mail.button>
@endsection
