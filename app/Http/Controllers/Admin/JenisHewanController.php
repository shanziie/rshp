<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisHewan;

class JenisHewanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // jika ingin proteksi admin: $this->middleware('role:admin');
    }

    public function index()
    {
        $jenisHewan = DB::table('jenis_hewan')
        ->select('idjenis_hewan', 'nama_jenis_hewan')
        ->get();

        return view('admin.jenis-hewan.index', compact('jenisHewan'));
    }

    public function create()
    {
        return view('jenis-hewan.create'); // resources/views/jenis-hewan/create.blade.php
    }

    public function store(Request $request)
    {
        // B: validasi
        $this->validateJenisHewan($request);

        // ambil input
        $data = $request->only(['nama', 'keterangan']);

        // C: format nama
        $data['nama'] = $this->formatNamaJenisHewan($data['nama']);

        // C: simpan
        $jenis = $this->createJenisHewan($data);

        return redirect()->route('admin.jenis-hewan.index')
                         ->with('success', "Jenis hewan \"{$jenis->nama}\" berhasil ditambahkan.");
    }

    // B: VALIDATION
    private function validateJenisHewan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:jenis_hewan,nama',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'nama.required' => 'Nama jenis hewan wajib diisi.',
            'nama.unique' => 'Nama jenis hewan sudah ada di database.',
            'nama.max' => 'Panjang nama maksimal 100 karakter.',
        ]);
    }

// C: HELPER
private function createJenisHewan(array $data)
{
    try {
        return JenisHewan::create([
            'nama_jenis_hewan' => $this->formatNamaJenisHewan($data['nama']),
            'keterangan' => $data['keterangan'] ?? null,
        ]);
    } catch (Exception $e) {
        throw new Exception('Gagal menyimpan data jenis hewan: ' . $e->getMessage());
    }
}

private function formatNamaJenisHewan(string $nama): string
{
    $nama = trim(preg_replace('/\s+/', ' ', $nama));
    return ucwords(strtolower($nama));
}
}
