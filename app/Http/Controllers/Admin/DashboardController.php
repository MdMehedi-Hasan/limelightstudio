<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $counts = Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('admin.dashboard', [
            'pending' => (int) ($counts['pending'] ?? 0),
            'approved' => (int) ($counts['approved'] ?? 0),
            'rejected' => (int) ($counts['rejected'] ?? 0),
            'revenue' => (int) Order::where('status', 'approved')->sum('amount'),
            'today' => Order::where('created_at', '>=', now('Asia/Dhaka')->startOfDay()->utc())->count(),
            'month' => (int) Order::where('status', 'approved')->where('approved_at', '>=', now('Asia/Dhaka')->startOfMonth()->utc())->sum('amount'),
            'recent' => Order::latest()->limit(8)->get(),
        ]);
    }
}
