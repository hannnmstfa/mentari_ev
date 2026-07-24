<?php

namespace App\Http\Controllers;

use App\Exports\PengeluaranExport;
use App\Models\Pemasukan;
use App\Models\pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class PengeluaranController extends Controller
{

    public function index(Request $request)
    {
        // Ambil query pencarian dari request
        $search = $request->input('search');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Query data dengan filter pencarian
        $query = Pengeluaran::query();

        if ($search) {
            $query->where('deskripsi_pengeluaran', 'like', '%' . $search . '%')
                ->orWhere('jumlah', 'like', '%' . $search . '%')
                ->orWhere('nominal', 'like', '%' . $search . '%');
        }

        // Filter berdasarkan rentang tanggal jika ada
        if ($startDate && $endDate) {
            $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        // Paginate hasil query (15 item per halaman)
        $pengeluaran = $query->paginate(15)->appends([
            'search' => $search,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
        $bulan = $request->bulan ?? date("Y-m");

        $history_pengeluaran = pengeluaran::onlyTrashed()->where("updated_at", "LIKE", $bulan . '%')->orderBy('updated_at', 'asc')->get();
        // Kirim data ke view
        return view("pengeluaran.index", compact("pengeluaran", "search", "startDate", "endDate", "history_pengeluaran", "bulan"));
    }


    public function export(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $search = $request->input('search');

        return Excel::download(
            new PengeluaranExport($startDate, $endDate, $search),
            'pengeluaran-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
    public function create()
    {
        $pengeluaran = pengeluaran::all();

        return view("pengeluaran.create");
    }
    public function edit($id)
    {
        $pengeluaran = pengeluaran::find($id);

        return view("pengeluaran.edit", compact('pengeluaran'));
    }


    public function history(Request $request)
    {
        $bulan = $request->bulan;

        $history_pengeluaran = Pengeluaran::onlyTrashed()
            ->when($bulan, function ($query) use ($bulan) {
                $query->whereMonth('updated_at', Carbon::parse($bulan)->month)
                    ->whereYear('updated_at', Carbon::parse($bulan)->year);
            })
            ->orderBy('updated_at', 'desc')
            ->get();

        // Ambil juga data pengeluaran utama agar tetap bisa tampil
        $pengeluaran = Pengeluaran::paginate(10);

        return view('pengeluaran.index', compact('pengeluaran', 'history_pengeluaran', 'bulan'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'deskripsi_pengeluaran' => 'required|string',
            "jumlah" => "required|integer|min:1",
            "nominal" => "required|integer|min:1",


        ]);


        pengeluaran::create([
            'deskripsi_pengeluaran' => $request->deskripsi_pengeluaran,
            'jumlah' => $request->jumlah,
            'nominal' => $request->nominal,
            'total' => $request->nominal,
        ]);
        Alert::success('Berhasil', 'Berhasil Menambahkan Pengeluaran');
        return redirect()->route('pengeluaran.index');
    }

    public function update(Request $request, $id)
    {
        $pengeluaran = pengeluaran::find($id);
        $request->validate([
            'deskripsi_pengeluaran' => 'required|string',
            "jumlah" => "required|integer|min:1",
            "nominal" => "required|integer|min:1",
        ]);


        if ($request) {
            $pengeluaran->update([
                'deskripsi_pengeluaran' => $request->deskripsi_pengeluaran,
                'jumlah' => $request->jumlah,
                'nominal' => $request->nominal,
                'total' => $request->nominal,
            ]);
            Alert::success('Sukses', 'Berhasil Mengubah Pengeluaran');
            return redirect()->route('pengeluaran.index');
        } else {
            Alert::error('Gagal', 'Tidak Dapat Mengubah Pengeluaran');
            return redirect()->route('pengeluaran.index');
        }
    }
    public function destroy($id)
    {
        $pengeluaran = pengeluaran::findOrFail($id);
        $pengeluaran->delete();
        Alert::success('Sukses', 'Berhasil Delete Pengeluaran');
        return redirect()->route('pengeluaran.index')->with('success', 'Data transaksi_jual berhasil dihapus.');
    }
}