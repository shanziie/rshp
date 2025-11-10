<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // 🧩 Nama tabel di database kamu
    protected $table = 'role';

    // 🧩 Primary key
    protected $primaryKey = 'idrole';

    protected $fillable = [
        'nama_role',
    ];

    public function roleUser()
    {
        return $this->hasMany(RoleUser::class, 'idrole', 'idrole');
    }
}
