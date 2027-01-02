<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Package;
use App\Services\OrderDelivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), Order::STATUSES, true) ? $request->query('status') : null;

        $orders = Order::query()
            ->when($status, fn ($q) => $q->where('status', $status), fn ($q) => $q->placed())
            ->when($request->query('package'), fn ($q, $p) => $q->whereHas('package', fn ($w) => $w->where('slug', $p)))
            ->search($request->query('q'))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'packages' => Package::orderBy('sort')->get(),
            'counts' => Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
            'pendingValue' => (int) Order::where('status', 'pending')->sum('amount'),
            'approvedValue' => (int) Order::where('status', 'approved')->sum('amount'),
            'unpaidValue' => (int) Order::where('status', 'unpaid')->sum('amount'),
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('package')]);
    }

    public function screenshot(Order $order)
    {
        if ($order->screenshotIsExternal()) {
            return redirect()->away($order->screenshot_path);
        }
        abort_unless($order->screenshot_path && Storage::disk('local')->exists($order->screenshot_path), 404);

        return Storage::disk('local')->response($order->screenshot_path, null, ['Cache-Control' => 'private, max-age=3600']);
    }

    public function approve(Order $order, OrderDelivery $delivery)
    {
        if ($order->status === 'approved') {
            return back()->with('error', 'This order is already approved. Use "Resend" to send it again.');
        }

        try {
            $note = $delivery->approve($order);
        } catch (Throwable $e) {
            Log::error('Approve failed for '.$order->code.': '.$e->getMessage());

            return back()->with('error', 'Approved, but the email could not be sent: '.$e->getMessage());
        }

        return back()->with('ok', "Approved. {$note}.");
    }

    public function resend(Order $order, OrderDelivery $delivery)
    {
        abort_unless($order->status === 'approved', 422);

        try {
            $note = $delivery->approve($order);
        } catch (Throwable $e) {
            return back()->with('error', 'The email could not be sent: '.$e->getMessage());
        }

        return back()->with('ok', "Sent again. {$note}. The download link has been renewed.");
    }

    public function reject(Request $request, Order $order, OrderDelivery $delivery)
    {
        $data = $request->validate(['note' => 'nullable|string|max:500']);

        try {
            $delivery->reject($order, $data['note'] ?? null);
        } catch (Throwable $e) {
            return back()->with('error', 'Rejected, but the email could not be sent: '.$e->getMessage());
        }

        return back()->with('ok', 'Rejected. The buyer has been emailed.');
    }
}
