<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'id_pelanggan';

    protected $fillable = [
        'nama_pelanggan',
        'nomor_telepon',
        'alamat_pelanggan',
    ];

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'id_pelanggan', 'id_pelanggan');
    }
}
