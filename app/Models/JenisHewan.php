<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // <-- (A) Import trait ini
use App\Models\RasHewan;

class JenisHewan extends Model
{
    use HasFactory, SoftDeletes; // <-- (B) Gunakan trait ini

    protected $table = 'jenis_hewan';
    protected $primaryKey = 'idjenis_hewan';
    public $timestamps = false; // TIDAK ADA created_at/updated_at

    protected $fillable = [
        'nama_jenis_hewan',
        // Jika Anda ingin mencatat siapa yang menghapus, tambahkan kolom di DB dan di fillable:
        // 'deleted_by' 
    ];

    // 1 jenis hewan punya banyak ras
    public function rasHewan()
    {
        return $this->hasMany(
            RasHewan::class,
            'idjenis_hewan',
            'idjenis_hewan'
        );
    }
}