@extends('layout.back')

@section('content')
<div class="row">
    {{-- BAGIAN 1: DETAIL LAPORAN --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <div class="card-title fw-bold">Detail Laporan</div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="fw-bold">Pelapor</label>
                    <p>{{ $laporan->masyarakat->nama }} ({{ $laporan->masyarakat->telp }})</p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Kategori</label>
                    <p class="badge bg-secondary">{{ $laporan->kategori->nama_kategori }}</p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Tanggal Lapor</label>
                    <p>{{ $laporan->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Status Saat Ini</label>
                    <p>
                        @if($laporan->status == 'Pending') <span class="badge bg-warning">Pending</span>
                        @elseif($laporan->status == 'Proses') <span class="badge bg-info">Proses</span>
                        @else <span class="badge bg-success">Selesai</span>
                        @endif
                    </p>
                </div>
                <hr>
                <div class="mb-3">
                    <label class="fw-bold">Judul</label>
                    <h5>{{ $laporan->judul }}</h5>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Isi Laporan</label>
                    <p class="text-muted">{{ $laporan->isi_laporan }}</p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Lokasi</label>
                    <p>{{ $laporan->lokasi }}</p>
                </div>
                @if($laporan->foto)
                    <div class="mb-3">
                        <label class="fw-bold">Foto Bukti</label><br>
                        <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Laporan" class="img-fluid rounded" style="max-height: 200px">
                    </div>
                @endif
                
                <div class="mt-4">
                    <a href="{{ route('laporan.index') }}" class="btn btn-secondary w-100">Kembali</a>
                </div>
            </div>
        </div>
    </div>

    {{-- BAGIAN 2: DISKUSI / TANGGAPAN --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="card-title fw-bold">Riwayat Tindak Lanjut & Diskusi</div>
            </div>
            <div class="card-body bg-light" style="height: 400px; overflow-y: auto; padding: 20px;">
                
                @if($laporan->tanggapans->isEmpty())
                    <div class="text-center text-muted mt-5">
                        <i class="fas fa-comments fa-3x mb-3"></i>
                        <p>Belum ada tanggapan untuk laporan ini.</p>
                    </div>
                @else
                    @foreach($laporan->tanggapans as $chat)
                        @if($chat->petugas_id)
                            {{-- CHAT PETUGAS (KANAN - BIRU) --}}
                            <div class="d-flex justify-content-end mb-3">
                                <div class="p-3 rounded bg-primary text-white" style="max-width: 70%;">
                                    <small class="fw-bold d-block mb-1">
                                        {{ $chat->petugas->nama }} (Petugas)
                                        <i class="fas fa-check-circle ms-1"></i>
                                    </small>
                                    <p class="mb-0">{{ $chat->tanggapan }}</p>
                                    <small class="d-block text-end mt-2 opacity-75" style="font-size: 0.7rem;">
                                        {{ $chat->created_at->format('d M H:i') }}
                                    </small>
                                </div>
                            </div>
                        @else
                            {{-- CHAT MASYARAKAT (KIRI - PUTIH/ABU) --}}
                            <div class="d-flex justify-content-start mb-3">
                                <div class="p-3 rounded bg-white border shadow-sm" style="max-width: 70%;">
                                    <small class="fw-bold d-block mb-1 text-dark">
                                        {{ $laporan->masyarakat->nama }} (Pelapor)
                                    </small>
                                    <p class="mb-0 text-dark">{{ $chat->tanggapan }}</p>
                                    <small class="d-block mt-2 text-muted" style="font-size: 0.7rem;">
                                        {{ $chat->created_at->format('d M H:i') }}
                                    </small>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            {{-- BAGIAN 3: FORM BALASAN --}}
            <div class="card-footer bg-white">
                <form action="{{ route('laporan.tanggapi', $laporan->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Update Status</label>
                            <select name="status" class="form-select">
                                <option value="Pending" {{ $laporan->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Proses" {{ $laporan->status == 'Proses' ? 'selected' : '' }}>Sedang Diproses</option>
                                <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Isi Tanggapan</label>
                            <textarea name="tanggapan" rows="3" class="form-control" placeholder="Tulis tanggapan atau update pengerjaan disini..." required></textarea>
                        </div>
                        <div class="col-md-12 mt-3 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i> Kirim Tanggapan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection