নতুন প্রিসেট অর্ডার

Order ID: {!! $order->code !!}
Name: {!! $order->name !!}
Email: {!! $order->email !!}
Phone: {!! $order->phone !!}
Package: {!! $order->package_name !!}
Amount: {!! $order->amount !!} Tk
Method: {!! $order->method !!}
Sender: {!! $order->sender !!}
TrxID / Ref: {!! $order->trx_id !!}

Admin panel: {!! route('admin.orders.show', $order) !!}
