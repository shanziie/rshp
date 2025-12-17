<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\TemuDokter; 
use App\Models\DetailRekamMedis; 
use App\Models\RoleUser;         


class RekamMedis extends Model
{
    protected $table = 'rekam_medis';
    protected $primaryKey = 'idrekam_medis';
    public $timestamps = false; 

    protected $fillable = [
        'idreservasi_dokter', 
        'created_at',
        'anamnesa',
        'temuan_klinis',
        'diagnosa',
        'dokter_pemeriksa', // idrole_user
    ];
    
    protected $casts = [
        'created_at' => 'datetime',
    ];

    // ==========================================
    // RELASI
    // ==========================================

    public function temuDokter()
    {
        // Rekam Medis dimiliki oleh satu sesi Temu Dokter
        return $this->belongsTo(TemuDokter::class, 'idreservasi_dokter', 'idreservasi_dokter');
    }
    
    public function detail()
    {
        // Rekam Medis memiliki banyak Detail Tindakan/Terapi
        return $this->hasMany(DetailRekamMedis::class, 'idrekam_medis', 'idrekam_medis');
    }
    
    public function dokterPemeriksa()
    {
        // Dokter yang mencatat rekam medis ini (role_user)
        return $this->belongsTo(RoleUser::class, 'dokter_pemeriksa', 'idrole_user');
    }
}