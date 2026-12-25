<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    /** Defaults used until the admin saves the settings page. */
    public const DEFAULTS = [
        'admin_email' => 'help.limelightstudio@gmail.com',
        'bkash_number' => '01835951645',
        'nagad_number' => '01623957895',
        'bank_account' => '1263915496001',
        'bank_name' => 'The City Bank PLC',
        'bank_account_name' => 'Limelight',
        'bank_branch' => 'Gulshan Avenue Branch',
        'download_days' => '7',
    ];

    public static function all_(): array
    {
        return Cache::rememberForever('settings', function () {
            $saved = static::query()->pluck('value', 'key')->all();

            return array_merge(self::DEFAULTS, array_filter($saved, fn ($v) => $v !== null && $v !== ''));
        });
    }

    public static function get(string $key, $default = null)
    {
        return static::all_()[$key] ?? $default;
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            if (array_key_exists($key, self::DEFAULTS)) {
                static::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }
        Cache::forget('settings');
    }

    /** Payment methods shown in the presets page payment box. */
    public static function paymentMethods(): array
    {
        $s = static::all_();

        return [
            ['m' => 'bKash (Personal)', 'n' => $s['bkash_number']],
            ['m' => 'Nagad (Personal)', 'n' => $s['nagad_number']],
            ['m' => 'ব্যাংক ট্রান্সফার', 'n' => $s['bank_account'],
                'd' => e($s['bank_account_name']).' · '.e($s['bank_name']).'<br>'.e($s['bank_branch'])],
        ];
    }
}
