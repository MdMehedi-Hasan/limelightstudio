<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** A "Book a date" enquiry from the home page. */
class Enquiry extends Model
{
    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'booked' => 'Booked', 'closed' => 'Closed'];

    protected $fillable = [
        'code', 'name', 'phone', 'email', 'event_date', 'package', 'message',
        'status', 'admin_note', 'contacted_at', 'ip', 'user_agent',
    ];

    protected $casts = [
        'event_date' => 'date',
        'contacted_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public static function newCode(): string
    {
        do {
            $code = 'BK'.now('Asia/Dhaka')->format('ymd').'-'.Str::upper(Str::random(4));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function whatsapp(): string
    {
        return 'https://wa.me/880'.substr($this->phone, 1);
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }

        return $q->where(fn ($w) => $w->where('code', 'like', "%{$term}%")->orWhere('name', 'like', "%{$term}%")
            ->orWhere('phone', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")
            ->orWhere('package', 'like', "%{$term}%")->orWhere('message', 'like', "%{$term}%"));
    }

    /** Fields used by the BookingEnquiry email. */
    public function toMailArray(): array
    {
        return [
            'id' => $this->code, 'name' => $this->name, 'phone' => $this->phone, 'email' => (string) $this->email,
            'date' => $this->event_date?->format('Y-m-d') ?? '', 'pkg' => (string) $this->package, 'msg' => (string) $this->message,
        ];
    }
}
