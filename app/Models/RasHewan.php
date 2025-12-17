<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\JenisHewan;
use App\Models\Pet; // Wajib di-import

class RasHewan extends Model
{
    use SoftDeletes;

    protected $table = 'ras_hewan';
    protected $primaryKey = 'idras_hewan';
    public $timestamps = true;

    protected $fillable = [
        'nama_ras',
        'idjenis_hewan',
        'deleted_by'
    ];
    
    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    /**
     * Relasi One-to-One: Ras milik satu Jenis Hewan
     */
    public function jenisHewan()
    {
        // RasHewan.idjenis_hewan -> JenisHewan.idjenis_hewan
        return $this->belongsTo(JenisHewan::class, 'idjenis_hewan', 'idjenis_hewan')->withTrashed();
    }
    
    /**
     * Relasi One-to-Many: Ras memiliki banyak Pet
     * Ini yang dibutuhkan untuk mengatasi Call to undefined relationship [pets]
     */
    public function pets() 
    {
        // Pet.idras_hewan -> RasHewan.idras_hewan
        return $this->hasMany(Pet::class, 'idras_hewan', 'idras_hewan'); 
    }
    
    /**
     * Relasi ke User yang melakukan soft delete (Auditing).
     */
    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by', 'iduser')->withTrashed();
    }
}