<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User; 
use App\Models\Pet; 

class Pemilik extends Model
{
    use SoftDeletes;
    // use HasFactory; 

    // Konfigurasi Tabel
    protected $table = 'pemilik';
    protected $primaryKey = 'idpemilik';
    public $timestamps = true; // Sesuai dengan ALTER TABLE Anda

    // Kolom yang dapat diisi secara massal (Dihilangkan 'nama')
    protected $fillable = [
        'iduser', 
        'no_wa', 
        'alamat',
        'deleted_by'
    ];
    
    // Tipe data casting untuk kolom deleted_at
    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    // ==========================================
    // RELASI
    // ==========================================

    /**
     * Relasi ke akun User yang terkait dengan pemilik ini.
     * Harus menggunakan withTrashed() karena Pemilik mungkin merujuk ke User yang dihapus (Soft Delete).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser')->withTrashed(); // <-- PASTIKAN withTrashed()
    }

    /**
     * Relasi ke daftar Pet (hewan peliharaan) milik pemilik ini.
     */
    public function pets()
    {
        return $this->hasMany(Pet::class, 'idpemilik', 'idpemilik');
    }

    /**
     * Relasi ke User yang melakukan soft delete pada record ini (Auditing).
     */
    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'iduser')->withTrashed();
    }
    
    // ==========================================
    // ACCESSOR (OPTIONAL)
    // ==========================================
    
    /**
     * Accessor untuk mendapatkan Nama Pemilik melalui relasi User.
     * Contoh penggunaan: $pemilik->nama (menggantikan $pemilik->user->nama)
     */
    public function getNamaAttribute()
    {
        return $this->user->nama ?? '—';
    }
}