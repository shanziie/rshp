namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DetailRekamMedis;
use App\Models\RekamMedis;
use Illuminate\Http\Request;

class DetailRekamMedisController extends Controller
{
    public function index(RekamMedis $rekam_medis)
    {
        $details = $rekam_medis->detailRekamMedis;
        return view('dokter.rekam_medis.detail.index', compact('rekam_medis','details'));
    }

    public function create(RekamMedis $rekam_medis)
    {
        return view('dokter.rekam_medis.detail.create', compact('rekam_medis'));
    }

    public function store(Request $request, RekamMedis $rekam_medis)
    {
        $request->validate([
            'tindakan' => 'required',
            'catatan' => 'nullable'
        ]);

        DetailRekamMedis::create([
            'idrekam_medis' => $rekam_medis->idrekam_medis,
            'tindakan' => $request->tindakan,
            'catatan' => $request->catatan
        ]);

        return redirect()
            ->route('dokter.rekam-medis.detail.index', $rekam_medis)
            ->with('success','Detail rekam medis ditambahkan');
    }

    public function edit(RekamMedis $rekam_medis, DetailRekamMedis $detail)
    {
        return view('dokter.rekam_medis.detail.edit', compact('rekam_medis','detail'));
    }

    public function update(Request $request, RekamMedis $rekam_medis, DetailRekamMedis $detail)
    {
        $detail->update($request->only('tindakan','catatan'));

        return redirect()
            ->route('dokter.rekam-medis.detail.index', $rekam_medis)
            ->with('success','Detail diperbarui');
    }

    public function destroy(RekamMedis $rekam_medis, DetailRekamMedis $detail)
    {
        $detail->delete();
        return back()->with('success','Detail dihapus');
    }
}
