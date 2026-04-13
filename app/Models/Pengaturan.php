<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Pengaturan extends Model
{
    protected $fillable = ['kunci', 'nilai', 'deskripsi'];

    // Ambil nilai setting, dengan fallback default
    public static function nilai(string $kunci, mixed $default = null): mixed
    {
        return Cache::remember("pengaturan_{$kunci}", 60, function () use ($kunci, $default) {
            return static::where('kunci', $kunci)->value('nilai') ?? $default;
        });
    }

    // Set nilai dan clear cache
    public static function set(string $kunci, mixed $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        Cache::forget("pengaturan_{$kunci}");
    }
}
