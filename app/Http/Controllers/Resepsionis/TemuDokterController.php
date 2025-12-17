<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemuDokter;
use App\Models\Pet;
use App\Models\RoleUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule; // <-- Import Rule untuk validasi updateStatus

class TemuDokterController extends Controller
{
    // List semua reservasi (antrian aktif dan riwayat)
    public function index()
    {
        $filter = request('filter', 'aktif'); // default aktif (W, P)
        
        $query = TemuDokter::with(['pet.pemilik.user', 'dokterRoleUser.user']) // Menggunakan dokterRoleUser
                           ->orderBy('waktu_daftar', 'desc');
                            
        if ($filter == 'aktif') {
            $query->whereIn('status', ['W', 'P']); // Waiting, Processing
        } else {
            $query->whereIn('status', ['S', 'C']); // Selesai, Dibatalkan
        }
        
        $list = $query->paginate(20);
        $listPet = Pet::with('pemilik.user')->get(); // Untuk dropdown pendaftaran
        
        // Dokter (idrole: 2) dan Perawat (idrole: 3) yang aktif
        $listDokterPerawat = RoleUser::whereIn('idrole', [2, 3])->where('status', 1)->with('user')->get();

        // KOREKSI: Mengubah view name dari temu_dokter.index menjadi reservasi.index
        return view('resepsionis.reservasi.index', compact('list', 'filter', 'listPet', 'listDokterPerawat'));
    }

    // Proses pendaftaran Temu Dokter (Reservasi)
    public function store(Request $request)
    {
        $request->validate([
            'idpet' => 'required|exists:pet,idpet',
            // idrole_user dibuat nullable/opsional karena penugasan bisa dilakukan nanti
            'idrole_user' => 'nullable|exists:role_user,idrole_user', 
        ]);

        // Hitung nomor urut berikutnya
        $nextNoUrut = TemuDokter::max('no_urut') + 1;

        TemuDokter::create([
            'idpet' => $request->idpet,
            // KOREKSI: Hilangkan default ke Resepsionis. Jika null, biarkan null.
            'idrole_user' => $request->idrole_user, 
            'no_urut' => $nextNoUrut,
            'status' => 'W', // Waiting
            'waktu_daftar' => now(),
        ]);

        return redirect()->back()->with('success', 'Reservasi/Antrian berhasil dibuat. No Urut: ' . $nextNoUrut);
    }
    
    // Update status Temu Dokter (e.g., dari W ke P, atau P ke S)
    public function updateStatus(Request $request, TemuDokter $temu_dokter)
    {
        // KOREKSI: Pastikan Rule diimport di atas
        $request->validate(['status' => ['required', Rule::in(['W', 'P', 'S', 'C'])]]);
        
        $temu_dokter->update([
            'status' => $request->status,
        ]);
        
        return redirect()->back()->with('success', 'Status reservasi berhasil diubah menjadi ' . $request->status);
    }

    // Batalkan Temu Dokter (Update status ke C)
    public function destroy(TemuDokter $temu_dokter)
    {
        $temu_dokter->update(['status' => 'C']); // Cancelled
        return redirect()->back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}