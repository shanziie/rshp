<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;
// Asumsi: TemuDokter TIDAK menggunakan SoftDeletes berdasarkan skema Anda
// public $timestamps = false; (Karena hanya waktu_daftar yang ada, tapi CURRENT_TIMESTAMP)

class TemuDokter extends Model
{
    protected $table = 'temu_dokter';
    protected $primaryKey = 'idreservasi_dokter';
    public $timestamps = false; // Hanya waktu_daftar yang otomatis

    protected $fillable = [
        'no_urut',
        'status',
        'idpet',
        'idrole_user',
    ];

    protected $casts = [
        'waktu_daftar' => 'datetime',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'idpet', 'idpet');
    }

    public function rekamMedis()
    {
        // TemuDokter (reservasi) memiliki satu Rekam Medis
        return $this->hasOne(RekamMedis::class, 'idreservasi_dokter', 'idreservasi_dokter');
    }
    
    public function dokterRoleUser()
    {
        // Dokter (RoleUser) yang bertanggung jawab atas sesi ini
        return $this->belongsTo(RoleUser::class, 'idrole_user', 'idrole_user');
    }

    // ===============================
    // Accessors / Helper Attributes
    // ===============================

    protected function petName(): Attribute
    {
        return Attribute::make(
            get: fn () => optional($this->pet)->nama ?? 'N/A'
        );
    }

    protected function ownerName(): Attribute
    {
        return Attribute::make(
            get: fn () => optional(optional($this->pet)->pemilik)->user->nama ?? 'N/A'
        );
    }

    protected function waktuFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => optional($this->waktu_daftar)?->format('H:i') ?? '-'
        );
    }
}