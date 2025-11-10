<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 🧩 Nama tabel sesuai di database
    protected $table = 'user';

    // 🧩 Primary key-nya bukan "id"
    protected $primaryKey = 'iduser';

    // 🧩 Kolom yang bisa diisi
    protected $fillable = [
        'nama',
        'email',
        'password',
    ];

    // 🧩 Kolom yang disembunyikan
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🧩 Tipe data yang di-cast
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi ke tabel pemilik
    public function pemilik()
    {
        return $this->hasOne(Pemilik::class, 'iduser', 'iduser');
    }

    // Relasi ke role_user
    public function roleUser()
    {
        return $this->hasMany(RoleUser::class, 'iduser', 'iduser');
    }
}
