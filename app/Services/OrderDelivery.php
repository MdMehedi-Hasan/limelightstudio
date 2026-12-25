<?php

namespace App\Services;

use App\Mail\OrderApproved;
use App\Mail\OrderRejected;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Approve / reject an order and send the buyer's email. */
class OrderDelivery
{
    public function __construct(private PresetZip $zips) {}

    /** Returns a short note about what was sent (shown to the admin). */
    public function approve(Order $order): string
    {
        $days = max(1, (int) Setting::get('download_days', 7));
        $order->forceFill([
            'status' => 'approved',
            'approved_at' => $order->approved_at ?? now(),
            'rejected_at' => null,
            'download_expires_at' => now()->addDays($days),
            'download_count' => 0,
        ])->save();

        $zip = null;
        $note = 'Download link pathano hoyeche';
        try {
            $zip = $this->zips->build($order);
            if (filesize($zip) > PresetZip::MAX_ATTACH_BYTES) {
                @unlink($zip);
                $zip = null;
                $note .= ' (ZIP boro, tai shudhu link)';
            } else {
                $note = 'Personal ZIP attach + download link pathano hoyeche';
            }
        } catch (Throwable $e) {
            Log::warning('ZIP build failed for '.$order->code.': '.$e->getMessage());
            $note = 'ZIP banano jay ni ('.$e->getMessage().'), shudhu download link pathano hoyeche';
        }

        try {
            Mail::to($order->email, $order->name)->send(new OrderApproved($order, $zip, $zip ? $this->zips->fileName($order) : null));
            $order->forceFill(['delivered_at' => now()])->save();
        } finally {
            if ($zip) {
                @unlink($zip);
            }
        }

        return $note;
    }

    public function reject(Order $order, ?string $note): void
    {
        $order->forceFill([
            'status' => 'rejected',
            'note' => $note,
            'rejected_at' => now(),
            'download_expires_at' => null,
        ])->save();

        Mail::to($order->email, $order->name)->send(new OrderRejected($order));
    }
}
