<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriKlinis extends Model
{
    use HasFactory;
    protected $table = 'kategori_klinis';
    protected $fillable = ['nama_kategori_klinis'];
}
