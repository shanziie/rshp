<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Role;
use App\Models\Pemilik; 
use App\Models\RoleUser; // Disarankan di-import untuk kejelasan

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'user';
    protected $primaryKey = 'iduser';
    // Hapus $keyType karena default sudah sesuai

    protected $fillable = [
        'nama', 
        'email', 
        'password', 
        'deleted_by', // Untuk auditing
        'remember_token', // Jika Anda menggunakannya di update
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    protected $casts = [
        // Pastikan kolom deleted_at ada
        'deleted_at' => 'datetime', 
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ==========================================
    // RELASI & HELPER
    // ==========================================

    public function roles()
    {
        // Relasi Many-to-Many dengan filter status aktif
        return $this->belongsToMany(Role::class, 'role_user', 'iduser', 'idrole')
                    ->wherePivot('status', 1) // Filter hanya status aktif
                    ->withPivot('status', 'idrole_user'); 
    }

    // Helper: Mengambil role pertama (Berguna untuk redirect/dashboard)
    public function firstRole()
    {
        return $this->roles()->first();
    }
    
    // Relasi Pemilik (One-to-One)
    public function pemilik()
    {
        return $this->hasOne(Pemilik::class, 'iduser', 'iduser');
    }

    // Helper: Cek apakah user memiliki role tertentu
    public function hasRole($roleName)
    {
        return $this->roles()->where('nama_role', $roleName)->exists();
    }

    // Relasi Auditing: Siapa yang menghapus user ini
    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'iduser')->withTrashed();
    }
}