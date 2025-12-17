<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Import Model yang menjadi relasi
use App\Models\User; 
use App\Models\Role; 
use App\Models\RekamMedis; 
use App\Models\TemuDokter; 

class RoleUser extends Model
{
    // TIDAK menggunakan SoftDeletes pada RoleUser sendiri

    // 1. Definisi Tabel
    protected $table = 'role_user';
    protected $primaryKey = 'idrole_user';
    
    // 2. WAJIB: Matikan Timestamps karena tidak ada di tabel SQL
    public $timestamps = false; 

    // 3. Tipe Data PK
    public $incrementing = true;
    protected $keyType = 'int';

    // 4. Fillable 
    protected $fillable = ['iduser', 'idrole', 'status'];

    // ==========================================
    // RELASI
    // ==========================================

    /**
     * Relasi ke Role. 
     * Harus menggunakan withTrashed() karena Role dapat di Soft Delete.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'idrole', 'idrole')->withTrashed();
    }

    /**
     * Relasi ke User.
     * Harus menggunakan withTrashed() karena User dapat di Soft Delete.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser')->withTrashed();
    }
    
    /**
     * Relasi ke Temu Dokter (Sesi yang ditangani oleh Dokter/Perawat Role ini)
     * Dokter Pemeriksa di tabel temu_dokter adalah idrole_user.
     */
    public function temuDokter()
    {
        return $this->hasMany(TemuDokter::class, 'idrole_user', 'idrole_user');
    }
    
    /**
     * Relasi ke Rekam Medis (Rekam Medis yang dicatat oleh Dokter Role ini)
     * Dokter Pemeriksa di tabel rekam_medis adalah dokter_pemeriksa (idrole_user).
     */
    public function rekamMedis()
    {
        return $this->hasMany(RekamMedis::class, 'dokter_pemeriksa', 'idrole_user');
    }
}