<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Package;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    private const TZ = 'Asia/Dhaka';

    public function __invoke()
    {
        $now = now(self::TZ);
        $counts = Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');
        $approved = Order::where('status', 'approved');

        $revenue = (int) (clone $approved)->sum('amount');
        $approvedCount = (int) ($counts['approved'] ?? 0);
        $rejectedCount = (int) ($counts['rejected'] ?? 0);
        $decided = $approvedCount + $rejectedCount;

        $monthStart = $now->copy()->startOfMonth();
        $lastMonthStart = $monthStart->copy()->subMonth();
        $month = (int) (clone $approved)->where('approved_at', '>=', $monthStart->copy()->utc())->sum('amount');
        $lastMonth = (int) (clone $approved)->whereBetween('approved_at', [$lastMonthStart->copy()->utc(), $monthStart->copy()->utc()])->sum('amount');

        // Last 30 days, one bar per day (Dhaka time). Small data set, so it is grouped in PHP to stay DB-agnostic.
        $from = $now->copy()->subDays(29)->startOfDay();
        $days = [];
        for ($d = $from->copy(); $d <= $now; $d->addDay()) {
            $days[$d->format('Y-m-d')] = ['date' => $d->copy(), 'orders' => 0, 'revenue' => 0];
        }
        Order::where('status', '!=', 'unpaid')->where('created_at', '>=', $from->copy()->utc())->get(['created_at', 'status', 'amount'])
            ->each(function ($o) use (&$days) {
                $k = $o->created_at->timezone(self::TZ)->format('Y-m-d');
                if (isset($days[$k])) {
                    $days[$k]['orders']++;
                    if ($o->status === 'approved') {
                        $days[$k]['revenue'] += $o->amount;
                    }
                }
            });

        $packages = Package::orderBy('sort')->get()->map(function (Package $p) {
            $q = Order::where('package_id', $p->id)->where('status', '!=', 'unpaid');

            return [
                'name' => $p->name_en,
                'price' => $p->price,
                'orders' => (clone $q)->count(),
                'approved' => (clone $q)->where('status', 'approved')->count(),
                'revenue' => (int) (clone $q)->where('status', 'approved')->sum('amount'),
                'files' => count($p->presetFiles()),
                'active' => $p->is_active,
            ];
        });

        $methods = Order::whereNotNull('method')->selectRaw('method, count(*) as c')->groupBy('method')->pluck('c', 'method');

        return view('admin.dashboard', [
            'pending' => (int) ($counts['pending'] ?? 0),
            'approved' => $approvedCount,
            'rejected' => $rejectedCount,
            'total' => (int) $counts->except('unpaid')->sum(),
            'unpaid' => (int) ($counts['unpaid'] ?? 0),
            'revenue' => $revenue,
            'avg' => $approvedCount ? (int) round($revenue / $approvedCount) : 0,
            'approvalRate' => $decided ? (int) round($approvedCount * 100 / $decided) : null,
            'today' => Order::where('status', '!=', 'unpaid')->where('created_at', '>=', $now->copy()->startOfDay()->utc())->count(),
            'week' => Order::where('status', '!=', 'unpaid')->where('created_at', '>=', $now->copy()->subDays(6)->startOfDay()->utc())->count(),
            'month' => $month,
            'lastMonth' => $lastMonth,
            'days' => array_values($days),
            'packages' => $packages,
            'methods' => $methods,
            'downloads' => (int) Order::where('status', 'approved')->sum('download_count'),
            'notDownloaded' => Order::where('status', 'approved')->where('download_count', 0)->count(),
            'oldestPending' => Order::where('status', 'pending')->oldest()->value('created_at'),
            'pendingList' => Order::where('status', 'pending')->oldest()->limit(5)->get(),
            'recent' => Order::placed()->latest()->limit(6)->get(),
            'newEnquiries' => Enquiry::where('status', 'new')->count(),
            'enquiries' => Enquiry::latest()->limit(5)->get(),
        ]);
    }

    /** "3 hours ago" style text for the pending warning. */
    public static function ago(?Carbon $t): string
    {
        return $t ? $t->diffForHumans() : '';
    }
}
