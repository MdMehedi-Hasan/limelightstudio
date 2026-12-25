<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['s' => Setting::all_()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'admin_email' => 'required|email',
            'bkash_number' => 'required|string|max:20',
            'nagad_number' => 'required|string|max:20',
            'bank_account' => 'required|string|max:40',
            'bank_account_name' => 'required|string|max:80',
            'bank_name' => 'required|string|max:80',
            'bank_branch' => 'required|string|max:80',
            'download_days' => 'required|integer|min:1|max:60',
        ]);
        Setting::put($data);

        return back()->with('ok', 'Settings save hoyeche.');
    }
}
