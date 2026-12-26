<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists((string) $request->query('status'), Enquiry::STATUSES) ? $request->query('status') : null;

        $enquiries = Enquiry::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->search($request->query('q'))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.enquiries.index', [
            'enquiries' => $enquiries,
            'status' => $status,
            'counts' => Enquiry::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
            'upcoming' => Enquiry::where('status', 'booked')->whereDate('event_date', '>=', now('Asia/Dhaka')->toDateString())->count(),
            'thisWeek' => Enquiry::where('created_at', '>=', now('Asia/Dhaka')->subDays(6)->startOfDay()->utc())->count(),
        ]);
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', ['e' => $enquiry]);
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))],
            'admin_note' => 'nullable|string|max:3000',
        ]);
        if ($data['status'] !== 'new' && ! $enquiry->contacted_at) {
            $data['contacted_at'] = now();
        }
        $enquiry->update($data);

        return back()->with('ok', 'Enquiry updated: '.Enquiry::STATUSES[$enquiry->status].'.');
    }
}
