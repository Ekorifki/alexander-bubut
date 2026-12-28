<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresPengerjaan extends Model
{
    protected $table = 'progres_pengerjaan';

    protected $primaryKey = 'id_progres';

    protected $fillable = [
        'id_work_order',
        'id_user_produksi',
        'tanggal_update',
        'status_progres',
        'dokumentasi_progres',
        'catatan_pengerjaan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_update' => 'datetime',
        ];
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class, 'id_work_order', 'id_work_order');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_produksi', 'id_user');
    }
}
