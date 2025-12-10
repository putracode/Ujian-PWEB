<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Laporan::select([
                'laporans.*',
                'masyarakats.nama as nama_pelapor',
                'kategoris.nama_kategori as nama_kategori_laporan'
            ])
                ->join('masyarakats', 'laporans.masyarakat_id', '=', 'masyarakats.id')
                ->join('kategoris', 'laporans.kategori_id', '=', 'kategoris.id');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('pelapor', function ($row) {
                    return $row->nama_pelapor;
                })
                ->addColumn('kategori', function ($row) {
                    return $row->nama_kategori_laporan;
                })
                ->editColumn('status', function ($row) {
                    if ($row->status == 'Pending') return '<span class="badge bg-warning">Pending</span>';
                    if ($row->status == 'Proses') return '<span class="badge bg-info">Proses</span>';
                    return '<span class="badge bg-success">Selesai</span>';
                })
                ->addColumn('action', function ($row) {
                    return '<a href="' . route('laporan.show', $row->id) . '" class="btn btn-primary btn-sm btn-round">
                                <i class="fas fa-eye"></i> Detail & Tanggapi
                            </a>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('back.laporan.index');
    }

    public function show($id)
    {
        // Ambil laporan beserta chat history-nya
        // Kita urutkan tanggapan dari yang terlama ke terbaru (seperti WA)
        $laporan = Laporan::with(['masyarakat', 'kategori', 'petugas', 'tanggapans.petugas', 'tanggapans.masyarakat'])
            ->findOrFail($id);

        return view('back.laporan.show', compact('laporan'));
    }

    public function tanggapi(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required',
            'status' => 'required',
        ]);

        $laporan = Laporan::findOrFail($id);

        // 1. Simpan Tanggapan (Chat)
        Tanggapan::create([
            'laporan_id' => $id,
            'petugas_id' => Auth::user()->petugas->id, // Asumsi User Admin sudah terhubung ke tabel Petugas
            'masyarakat_id' => null, // Karena yang balas adalah petugas
            'tanggapan' => $request->tanggapan,
        ]);

        // 2. Update Status Laporan & Petugas Penanggung Jawab
        $laporan->update([
            'status' => $request->status,
            'petugas_id' => Auth::user()->petugas->id, // Set petugas yang menangani
        ]);

        return redirect()->back()->with('success', 'Tanggapan berhasil dikirim dan status diperbarui.');
    }
}
