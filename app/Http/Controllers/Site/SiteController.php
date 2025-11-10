<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    public function index()
    {
        return view('site.home');
    }

    public function layanan_umum()
    {
        return view('site.layanan_umum');
    }

    public function tentang_kami()
    {
        return view('site.tentang_kami');
    }

    public function dokter_jaga()
    {
        return view('site.dokter_jaga');
    }

    public function instalasi_pendukung()
    {
        return view('site.instalasi_pendukung');
    }

    public function pendidikan()
    {
        return view('site.pendidikan');
    }

    public function penelitian()
    {
        return view('site.penelitian');
    }

    public function pelatihan()
    {
        return view('site.pelatihan');
    }

    // ✅ Fungsi baru untuk cek koneksi database
    public function cekKoneksi()
    {
        try {
            DB::connection()->getPdo();
            $dbName = DB::connection()->getDatabaseName();
            return response()->make(
                "✅ Koneksi ke database <strong>{$dbName}</strong> berhasil!",
                200,
                ['Content-Type' => 'text/html']
            );
        } catch (\Exception $e) {
            return response()->make(
                "❌ Gagal terkoneksi ke database: " . $e->getMessage(),
                500,
                ['Content-Type' => 'text/html']
            );
        }
    }
}
