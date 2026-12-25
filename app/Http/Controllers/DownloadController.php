<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PresetZip;

/** Personal, signed, time-limited preset download. */
class DownloadController extends Controller
{
    public function __invoke(Order $order, PresetZip $zips)
    {
        if (! $order->canDownload()) {
            return response()->view('site.download-expired', ['order' => $order], 410);
        }

        $path = $zips->build($order);
        $order->increment('download_count');

        return response()->download($path, $zips->fileName($order), ['Content-Type' => 'application/zip'])->deleteFileAfterSend();
    }
}
