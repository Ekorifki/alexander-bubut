<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'username',
        'password',
        'nama_lengkap',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'id_user', 'id_user');
    }

    public function progresPengerjaan(): HasMany
    {
        return $this->hasMany(ProgresPengerjaan::class, 'id_user_produksi', 'id_user');
    }

    public function notaPembayaran(): HasMany
    {
        return $this->hasMany(NotaPembayaran::class, 'id_user_admin', 'id_user');
    }
}
