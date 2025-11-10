<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class RasHewan extends Model
{
    use HasFactory;

    protected $table = 'ras_hewan'; // nama tabel di database kamu
    protected $fillable = ['nama_ras']; // kolom yang boleh diisi
}
