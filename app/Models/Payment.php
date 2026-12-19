<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const STATUSES = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'berhasil' => 'Berhasil',
        'gagal' => 'Gagal',
    ];

    protected $fillable = ['order_id', 'method', 'amount', 'proof_path', 'status', 'verified_at'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'verified_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
