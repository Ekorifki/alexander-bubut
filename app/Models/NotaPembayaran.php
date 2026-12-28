<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaPembayaran extends Model
{
    protected $table = 'nota_pembayaran';

    protected $primaryKey = 'id_nota';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_nota',
        'id_work_order',
        'id_user_admin',
        'tanggal_nota',
        'rincian_biaya',
        'total_biaya',
        'status_pembayaran',
        'bukti_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_nota' => 'date',
            'rincian_biaya' => 'array',
            'total_biaya' => 'decimal:2',
        ];
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'id_work_order', 'id_work_order');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_admin', 'id_user');
    }
}
