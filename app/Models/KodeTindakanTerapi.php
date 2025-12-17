<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Kategori;
use App\Models\KategoriKlinis;
use App\Models\User; // <-- TAMBAHKAN INI

class KodeTindakanTerapi extends Model
{
    // Asumsi: Tabel ini juga menggunakan Soft Deletes & Timestamps
    use SoftDeletes; 

    protected $table = 'kode_tindakan_terapi';
    protected $primaryKey = 'idkode_tindakan_terapi';
    public $timestamps = true; 

    protected $fillable = [
        'kode',
        'deskripsi_tindakan_terapi',
        'idkategori',
        'idkategori_klinis',
        'deleted_by' 
    ];
    
    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    // Relasi kembali ke Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'idkategori', 'idkategori')->withTrashed();
    }
    
    // Relasi ke KategoriKlinis
    public function kategoriKlinis()
    {
        return $this->belongsTo(KategoriKlinis::class, 'idkategori_klinis', 'idkategori_klinis')->withTrashed();
    }
    
    /**
     * Relasi Auditing: User yang melakukan soft delete.
     * INI ADALAH METHOD YANG HILANG DAN MENYEBABKAN ERROR RELATION NOT FOUND.
     */
    public function deletedByUser()
    {
        // KodeTindakanTerapi.deleted_by -> User.iduser
        return $this->belongsTo(User::class, 'deleted_by', 'iduser')->withTrashed();
    }
}