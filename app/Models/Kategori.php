<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User; 
use App\Models\KodeTindakanTerapi; // Wajib di-import agar relasi ditemukan

class Kategori extends Model
{
    use SoftDeletes;

    protected $table = 'kategori';
    protected $primaryKey = 'idkategori';
    // pastikan Eloquent menganggap primary key sebagai auto-increment integer
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'nama_kategori',
        'deleted_by'
    ];
    
    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    /**
     * Kategori memiliki banyak kode tindakan/terapi
     */
    public function kodeTindakanTerapi()
    {
        // Relasi yang digunakan untuk pencegahan hapus
        return $this->hasMany(KodeTindakanTerapi::class, 'idkategori', 'idkategori');
    }

    /**
     * Relasi ke User yang melakukan soft delete pada record ini (Auditing).
     */
    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'iduser')->withTrashed();
    }
}