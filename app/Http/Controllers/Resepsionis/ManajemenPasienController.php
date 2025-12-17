<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Pemilik;
use App\Models\Pet;
use App\Models\RasHewan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ManajemenPasienController extends Controller
{
    // READ: List semua Pet dan pemiliknya
    public function index()
    {
        $list = Pet::with(['pemilik.user', 'ras.jenisHewan'])->search(request('search'))->paginate(15);
        $rasHewan = RasHewan::with('jenisHewan')->get();

        return view('resepsionis.pasien.index', compact('list', 'rasHewan'));
    }

    // CREATE: Tampilkan formulir tambah
    public function create()
    {
        $rasHewan = RasHewan::with('jenisHewan')->get();
        $listPemilik = Pemilik::with('user')->get();
        return view('resepsionis.pasien.create', compact('rasHewan', 'listPemilik'));
    }

    // STORE: Proses penyimpanan Pet dan Pemilik baru (Transactional)
    public function store(Request $request)
    {
        // ... (Validasi di sini, sama seperti yang dirancang sebelumnya)

        DB::beginTransaction();
        try {
            $idpemilik = $request->idpemilik_existing;

            if (empty($idpemilik)) {
                // 1. Buat User baru (dengan role 'Pemilik')
                $user = User::create([
                    'nama' => $request->nama_pemilik,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                $user->roleUsers()->create(['idrole' => 5, 'status' => 1]); // ID 5 = Pemilik

                // 2. Buat Pemilik baru
                $pemilik = Pemilik::create([
                    'iduser' => $user->iduser,
                    'no_wa' => $request->no_wa,
                    'alamat' => $request->alamat,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                $idpemilik = $pemilik->idpemilik;
            }
            
            // 3. Simpan Pet
            Pet::create([
                'nama' => $request->nama_pet,
                'tanggal_lahir' => $request->tanggal_lahir,
                'warna_tanda' => $request->warna_tanda,
                'jenis_kelamin' => $request->jenis_kelamin,
                'idpemilik' => $idpemilik,
                'idras_hewan' => $request->idras_hewan,
                'created_at' => now(), 'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('resepsionis.pasien.index')->with('success', 'Data pasien baru berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }
    
    // EDIT: Tampilkan formulir edit
    public function edit(Pet $pasien) // Diterima sebagai $pasien (Sesuai rute {pasien})
    {
        $rasHewan = RasHewan::with('jenisHewan')->get();
        $listPemilik = Pemilik::with('user')->get();
        
        // SINKRONISASI: Definisikan $pet = $pasien untuk kompatibilitas view
        $pet = $pasien; 
        
        return view('resepsionis.pasien.edit', compact('pet', 'rasHewan', 'listPemilik'));
    }

    // UPDATE: Proses update Pet dan Pemilik (Transactional)
    public function update(Request $request, Pet $pasien) // Diterima sebagai $pasien
    {
        $pet = $pasien; // Variabel $pet untuk implementasi
        
        // ... (Validasi)
        
        DB::beginTransaction();
        try {
            // 1. Update data User dan Pemilik
            $user = $pasien->pemilik->user;
            if ($user) {
                $user->update([
                    'nama' => $request->nama_pemilik,
                    'email' => $request->email,
                    'updated_at' => now(),
                ]);
            }
            $pasien->pemilik->update([
                'no_wa' => $request->no_wa,
                'alamat' => $request->alamat,
                'updated_at' => now(),
            ]);

            // 2. Update data Pet
            $pasien->update([
                'nama' => $request->nama_pet,
                'tanggal_lahir' => $request->tanggal_lahir,
                'warna_tanda' => $request->warna_tanda,
                'jenis_kelamin' => $request->jenis_kelamin,
                'idras_hewan' => $request->idras_hewan,
                'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('resepsionis.pasien.index')->with('success', 'Data pasien berhasil diperbarui.');
        } catch (\Exception $e) {
             DB::rollBack();
             return redirect()->back()->withInput()->withErrors(['error' => 'Gagal memperbarui data: ' . $e->getMessage()]);
        }
    }

    public function destroy(Pet $pasien)
    {
  
        $pasien->delete();
        
        $pemilik = $pasien->pemilik;
        if ($pemilik && $pemilik->pets()->count() === 0) {
            $pemilik->delete();
        }
        
        return redirect()->route('resepsionis.pasien.index')->with('success', 'Data hewan berhasil dihapus.');
    }
}