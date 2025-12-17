<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute; // Fitur baru Laravel untuk accessor
use Carbon\Carbon;
// Tambahkan import Model yang menjadi relasi
use App\Models\Pemilik; 
use App\Models\RasHewan; 
use App\Models\User; // Untuk deletedByUser
use App\Models\TemuDokter; 
use App\Models\RekamMedis; 

class Pet extends Model
{
    use SoftDeletes;

    protected $table = 'pet';
    protected $primaryKey = 'idpet';
    public $timestamps = true;

    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'warna_tanda',
        'jenis_kelamin', 
        'idpemilik',
        'idras_hewan',
        'deleted_by',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ==========================================
    // RELASI (RELATIONSHIPS)
    // ==========================================

    /**
     * Relasi ke Pemilik (Belongs To)
     */
    public function pemilik()
    {
        // Menggunakan withTrashed() agar data Pet tetap bisa diakses meskipun Pemilik sudah di soft delete
        return $this->belongsTo(Pemilik::class, 'idpemilik', 'idpemilik')->withTrashed(); 
    }

    /**
     * Relasi ke Ras Hewan (Belongs To)
     */
    public function ras()
    {
        return $this->belongsTo(RasHewan::class, 'idras_hewan', 'idras_hewan')->withTrashed(); 
    }

    /**
     * Relasi ke User yang menghapus (Auditing)
     */
    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'iduser')->withTrashed(); 
    }

    /**
     * Relasi ke Temu Dokter / Reservasi (One to Many)
     */
    public function temuDokter()
    {
        return $this->hasMany(TemuDokter::class, 'idpet', 'idpet');
    }

    /**
     * Relasi ke Rekam Medis (Has Many Through)
     * Mengambil riwayat Rekam Medis Pet ini melalui tabel temu_dokter (reservasi).
     */
    public function rekamMedis()
    {
        // 
        return $this->hasManyThrough(
            RekamMedis::class,         // 1. Model Tujuan
            TemuDokter::class,         // 2. Model Perantara
            'idpet',                   // 3. Foreign Key di tabel perantara (temu_dokter)
            'idreservasi_dokter',      // 4. Foreign Key di tabel tujuan (rekam_medis)
            'idpet',                   // 5. Local Key di model ini (pet)
            'idreservasi_dokter'       // 6. Local Key di tabel perantara (temu_dokter)
        );
    }
    
    // ==========================================
    // ACCESSORS (DATA TAMBAHAN OTOMATIS)
    // ==========================================

    /**
     * Menghitung Umur Otomatis (Tahun dan Bulan)
     */
    protected function umurLengkap(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->tanggal_lahir) return '-';
                
                $bday = Carbon::parse($this->tanggal_lahir);
                $now = Carbon::now();
                $diff = $bday->diff($now);
                
                if ($diff->y > 0) {
                    return $diff->y . ' Tahun ' . $diff->m . ' Bulan';
                }
                return $diff->m . ' Bulan';
            }
        );
    }

    /**
     * Label Jenis Kelamin biar enak dibaca
     */
    protected function genderLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match($this->jenis_kelamin) {
                'J', 'L' => 'Jantan',
                'B', 'P' => 'Betina',
                default => 'Tidak Diketahui',
            }
        );
    }

    // ==========================================
    // SCOPES (FILTER PENCARIAN)
    // ==========================================

    /**
     * Filter cari hewan berdasarkan nama Pet atau nama Pemiliknya
     */
    public function scopeSearch($query, $keyword)
    {
        if (!$keyword) return $query;

        return $query->where('nama', 'like', "%{$keyword}%")
                     ->orWhereHas('pemilik.user', function($q) use ($keyword) {
                         // Mencari di nama User (Pemilik)
                         $q->where('nama', 'like', "%{$keyword}%");
                     });
    }

    /**
     * Scope untuk data yang masih aktif (belum di soft delete)
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }
}