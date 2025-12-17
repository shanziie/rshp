<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Import SoftDeletes

class Role extends Model
{
    use SoftDeletes; // Gunakan Trait ini

    protected $table = 'role';
    protected $primaryKey = 'idrole';

    protected $fillable = [
        'nama_role',
        'deleted_by' // Jika ada kolom ini di DB
    ];

    protected $dates = ['deleted_at'];

    // Relasi ke User
    public function users()
    {
        return $this->belongsToMany(User::class, 'role_user', 'idrole', 'iduser')
                    ->withPivot('status', 'idrole_user');
    }
}