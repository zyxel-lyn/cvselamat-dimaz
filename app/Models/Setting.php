<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'store_name', 'tagline', 'description', 'email', 'phone', 'whatsapp',
        'address', 'city', 'province', 'postal_code',
        'open_time', 'close_time', 'logo_path', 'is_open',
    ];

    protected function casts(): array
    {
        return ['is_open' => 'boolean'];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'store_name' => 'CV. Selamat',
            'is_open' => true,
        ]);
    }
}
