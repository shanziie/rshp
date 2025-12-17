<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Carbon\Carbon;

class Reservasi extends Model
{
   
    use HasFactory; 

    protected $table = 'temu_dokter'; 
    protected $primaryKey = 'idreservasi_dokter'; 
    
    protected $fillable = [
        'no_urut', 
        'waktu_daftar', 
        'status', 
        'idpet', 
        'idrole_user', 
      
    ];

    protected $casts = [
        'waktu_daftar' => 'datetime', 

    ];


}