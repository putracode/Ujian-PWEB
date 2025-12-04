<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanUserController extends Controller
{
    public function index(){
        return view('user.index');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->masyarakat) {
            return redirect()->back()
                ->with('error', 'Error: Akun Anda tidak terdaftar sebagai Masyarakat. Silakan login dengan akun Warga.');
        }

        $request->validate([
            'judul'       => 'required|max:255',
            'isi_laporan' => 'required',
            'lokasi'      => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('bukti_laporan', 'public');
        }

        Laporan::create([
            'masyarakat_id' => Auth::user()->masyarakat->id,
            'kategori_id'   => $request->kategori_id,
            'judul'         => $request->judul,
            'isi_laporan'   => $request->isi_laporan,
            'lokasi'        => $request->lokasi,
            'foto'          => $fotoPath,
            'status'        => 'Pending', 
            'petugas_id'    => null,      
        ]);

        return redirect()->route('laporansaya.index')
            ->with('success', 'Laporan berhasil dikirim! Pantau statusnya di sini.');
    }

    public function mine()
    {
        $masyarakatId = Auth::user()->masyarakat->id;

        $laporan = Laporan::where('masyarakat_id', $masyarakatId)
            ->with('kategori')
            ->latest()
            ->get();

        return view('user.laporan.mine', compact('laporan'));
    }

    public function show($id)
    {
        $laporan = Laporan::where('id', $id)
            ->where('masyarakat_id', Auth::user()->masyarakat->id)
            ->with(['tanggapans.petugas', 'tanggapans.masyarakat', 'kategori'])
            ->firstOrFail();

        return view('user.laporan.show', compact('laporan'));
    }

    public function balas(Request $request, $id)
    {
        $request->validate(['tanggapan' => 'required']);

        $laporan = Laporan::where('id', $id)
            ->where('masyarakat_id', Auth::user()->masyarakat->id)
            ->firstOrFail();

        Tanggapan::create([
            'laporan_id' => $id,
            'masyarakat_id' => Auth::user()->masyarakat->id, 
            'petugas_id' => null, 
            'tanggapan' => $request->tanggapan,
        ]);

        return back()->with('success', 'Pesan terkirim!');
    }
}
