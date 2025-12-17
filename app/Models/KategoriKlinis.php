<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 
use App\Models\User; // Digunakan untuk relasi deletedByUser

class KategoriKlinis extends Model
{
    use SoftDeletes; // <-- Pastikan ini ada

    protected $table = 'kategori_klinis';
    protected $primaryKey = 'idkategori_klinis'; // <-- PASTIKAN INI ADA & BENAR
    public $timestamps = true; // Sesuai ALTER TABLE Anda

    protected $fillable = [
        'nama_kategori_klinis', // <-- PASTIKAN INI ADA
        'deleted_by', 
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];
    
    // Relasi Auditing (Optional, tapi disarankan)
    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'iduser')->withTrashed();
    }
    
    // Relasi ke Kode Tindakan Terapi (One-to-Many)
    public function kodeTindakanTerapi()
    {
        // KategoriKlinis memiliki banyak KodeTindakanTerapi
        return $this->hasMany(KodeTindakanTerapi::class, 'idkategori_klinis', 'idkategori_klinis');
    }
}