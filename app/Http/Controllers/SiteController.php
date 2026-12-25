<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Setting;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home');
    }

    public function presets()
    {
        return view('site.presets', [
            'packages' => Package::active()->get()->map->toSiteArray()->values(),
            'payments' => Setting::paymentMethods(),
        ]);
    }
}
