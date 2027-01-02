<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class Order extends Model
{
    /** pending = payment details sent, waiting for approval. unpaid = old rows only; orders are saved with their payment details. */
    public const STATUSES = ['unpaid', 'pending', 'approved', 'rejected'];

    public const METHODS = ['bKash', 'Nagad', 'Bank'];

    public const MAX_DOWNLOADS = 10;

    protected $fillable = [
        'code', 'package_id', 'package_name', 'amount', 'name', 'email', 'phone',
        'method', 'sender', 'trx_id', 'screenshot_path', 'status', 'pay_token', 'paid_at', 'note',
        'approved_at', 'rejected_at', 'delivered_at', 'download_expires_at',
        'download_count', 'ip', 'user_agent',
    ];

    protected $hidden = ['pay_token'];

    protected $casts = [
        'paid_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'delivered_at' => 'datetime',
        'download_expires_at' => 'datetime',
        'amount' => 'integer',
        'download_count' => 'integer',
    ];

    /** Real orders: payment details were sent. */
    public function scopePlaced($q)
    {
        return $q->where('status', '!=', 'unpaid');
    }

    public static function label(string $status): string
    {
        return ['unpaid' => 'Not paid yet', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'][$status] ?? ucfirst($status);
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public static function newCode(): string
    {
        do {
            $code = 'LL'.now('Asia/Dhaka')->format('ymd').'-'.Str::upper(Str::random(4));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /** Personal download link — signed, so it can't be guessed or changed. */
    public function downloadUrl(): string
    {
        return URL::signedRoute('download', ['order' => $this->code]);
    }

    /** Orders imported from the Google Sheet keep their screenshot in Google Drive. */
    public function screenshotIsExternal(): bool
    {
        return str_starts_with((string) $this->screenshot_path, 'http');
    }

    public function canDownload(): bool
    {
        return $this->status === 'approved'
            && $this->download_expires_at
            && $this->download_expires_at->isFuture()
            && $this->download_count < self::MAX_DOWNLOADS;
    }

    public function scopeSearch($q, ?string $term)
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }

        return $q->where(function ($w) use ($term) {
            foreach (['code', 'name', 'email', 'phone', 'trx_id', 'sender'] as $col) {
                $w->orWhere($col, 'like', '%'.$term.'%');
            }
        });
    }
}
