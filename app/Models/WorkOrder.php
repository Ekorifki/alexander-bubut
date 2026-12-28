<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WorkOrder extends Model
{
    protected $table = 'work_orders';

    protected $primaryKey = 'id_work_order';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_work_order',
        'id_pelanggan',
        'id_user',
        'tanggal_wo',
        'status_wo',
        'total_estimasi_biaya',
        'qr_code_path',
        'qr_token',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_wo' => 'date',
            'total_estimasi_biaya' => 'decimal:2',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class, 'id_work_order', 'id_work_order');
    }

    public function progres(): HasMany
    {
        return $this->hasMany(ProgresPengerjaan::class, 'id_work_order', 'id_work_order')
            ->orderByDesc('tanggal_update');
    }

    public function nota(): HasOne
    {
        return $this->hasOne(NotaPembayaran::class, 'id_work_order', 'id_work_order');
    }
}
