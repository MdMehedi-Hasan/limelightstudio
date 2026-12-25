<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Package extends Model
{
    protected $fillable = [
        'slug', 'name_en', 'name_bn', 'subtitle_bn', 'price', 'old_price',
        'features', 'group_label', 'is_featured', 'is_active', 'sort',
    ];

    protected $casts = [
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'integer',
        'old_price' => 'integer',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort')->orderBy('id');
    }

    /** Folder (on the private disk) that holds this package's preset files. */
    public function filesDir(): string
    {
        return 'presets/'.$this->slug;
    }

    /** All preset files of this package, relative to filesDir(). */
    public function presetFiles(): array
    {
        $dir = $this->filesDir();

        return collect(Storage::disk('local')->allFiles($dir))
            ->map(fn ($p) => substr($p, strlen($dir) + 1))
            ->reject(fn ($p) => str_starts_with(basename($p), '.') || str_starts_with($p, '__MACOSX'))
            ->values()
            ->all();
    }

    /** Shape used by the presets page JavaScript (keeps the old static page's field names). */
    public function toSiteArray(): array
    {
        return [
            'id' => $this->slug,
            'en' => $this->name_en,
            'n' => $this->name_bn,
            'sub' => $this->subtitle_bn,
            'p' => $this->price,
            'old' => $this->old_price,
            'star' => $this->is_featured ? 1 : 0,
            'f' => $this->features ?? [],
        ];
    }
}
