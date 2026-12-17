<?php

namespace App\Http\Controllers\Pengepul;

use App\Http\Controllers\Controller;
use App\Models\Modal;
use App\Models\Petani;
use App\Models\TransaksiPanen;
use App\Models\PembayaranKewajiban;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->ambilDataLaporan($request);
        $data['petanis'] = Petani::orderBy('nama_petani')->get();

        return view('pengepul.laporan.index', $data);
    }

    public function cetak(Request $request)
    {
        return view('pengepul.laporan.cetak', $this->ambilDataLaporan($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->ambilDataLaporan($request);

        // Sama seperti nota transaksi: kalau Dompdf terpasang, unduh langsung
        // sebagai file PDF. Kalau belum, jatuh ke halaman cetak browser.
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pengepul.laporan.cetak_pdf', $data);
            $pdf->setPaper('a4', 'landscape');

            return $pdf->download('laporan-' . $data['jenisLaporan'] . '-' . now()->toDateString() . '.pdf');
        }

        return view('pengepul.laporan.cetak', $data);
    }

    private function ambilDataLaporan(Request $request): array
    {
        $jenisLaporan = $request->query('jenis', 'kewajiban');
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());
        $petaniId = $request->query('petani_id');

        $dataLaporan = [];
        $selectedPetani = $petaniId ? Petani::find($petaniId) : null;

        if ($jenisLaporan === 'kewajiban') {
            $query = Petani::with(['modals', 'transaksiPanens', 'pembayaranKewajibans']);
            if ($petaniId) {
                $query->where('id', $petaniId);
            }
            $dataLaporan = $query->orderBy('nama_petani')->get();
        } elseif ($jenisLaporan === 'transaksi') {
            $query = TransaksiPanen::with(['petani', 'details.komoditas'])
                ->whereBetween('tanggal_transaksi', [$startDate, $endDate]);
            if ($petaniId) {
                $query->where('petani_id', $petaniId);
            }
            $dataLaporan = $query->orderByDesc('tanggal_transaksi')->orderByDesc('created_at')->orderByDesc('id')->get();
        } elseif ($jenisLaporan === 'modal') {
            $query = Modal::with('petani')
                ->whereBetween('tanggal_pemberian', [$startDate, $endDate]);
            if ($petaniId) {
                $query->where('petani_id', $petaniId);
            }
            $dataLaporan = $query->orderByDesc('tanggal_pemberian')->orderByDesc('created_at')->orderByDesc('id')->get();
        }

        return compact(
            'jenisLaporan',
            'startDate',
            'endDate',
            'petaniId',
            'selectedPetani',
            'dataLaporan'
        );
    }
}
