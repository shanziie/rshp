<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Import relasi
use App\Models\RekamMedis; 
use App\Models\KodeTindakanTerapi; 

class DetailRekamMedis extends Model
{
    // Berdasarkan skema, tabel ini TIDAK memiliki Soft Deletes atau Timestamps
    protected $table = 'detail_rekam_medis';
    protected $primaryKey = 'iddetail_rekam_medis';
    public $timestamps = false; 

    protected $fillable = [
        'idrekam_medis',
        'idkode_tindakan_terapi',
        'detail',
    ];

    // ==========================================
    // RELASI
    // ==========================================

    /**
     * Relasi ke Rekam Medis (Many to One)
     */
    public function rekamMedis()
    {
        return $this->belongsTo(RekamMedis::class, 'idrekam_medis', 'idrekam_medis');
    }

    /**
     * Relasi ke Kode Tindakan/Terapi (Many to One)
     */
    public function kodeTindakanTerapi()
    {
        return $this->belongsTo(KodeTindakanTerapi::class, 'idkode_tindakan_terapi', 'idkode_tindakan_terapi')->withTrashed();
    }
}