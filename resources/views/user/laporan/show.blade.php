@extends('layout.user')

@section('content')
<div class="row justify-content-center">
    
    {{-- BAGIAN KIRI: DETAIL --}}
    <div class="col-lg-4 mb-4">
        <div class="card shadow border-0 rounded-4 h-100">
            <div class="card-header bg-white border-bottom p-3">
                <h6 class="fw-bold mb-0 text-secondary">Detail Laporan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="small text-muted fw-bold">Judul</label>
                    <p class="fw-bold text-dark">{{ $laporan->judul }}</p>
                </div>
                <div class="mb-3">
                    <label class="small text-muted fw-bold">Status</label><br>
                    @if($laporan->status == 'Pending') <span class="badge bg-warning text-dark">Pending</span>
                    @elseif($laporan->status == 'Proses') <span class="badge bg-info">Sedang Diproses</span>
                    @else <span class="badge bg-success">Selesai</span>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="small text-muted fw-bold">Isi Laporan</label>
                    <p class="text-secondary bg-light p-3 rounded">{{ $laporan->isi_laporan }}</p>
                </div>
                <div class="mb-3">
                    <label class="small text-muted fw-bold">Lokasi</label>
                    <p class="text-dark">{{ $laporan->lokasi }}</p>
                </div>
                @if($laporan->foto)
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Foto Lampiran</label>
                        <img src="{{ asset('storage/'.$laporan->foto) }}" class="img-fluid rounded border mt-1" alt="Bukti Laporan">
                    </div>
                @else
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Foto Lampiran</label>
                        <img src="/img/no-image.png" class="img-fluid rounded border mt-1" alt="Bukti Laporan">
                        <small class="form-text">Tidak melampirkan gambar.</small>
                    </div>
                @endif
                
                <div class="mt-4 d-flex align-items-end">
                    <a href="{{ route('laporansaya.index') }}" class="btn btn-outline-secondary w-100 rounded-pill">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- BAGIAN KANAN: CHAT ROOM --}}
    <div class="col-lg-8">
        <div class="card shadow border-0 rounded-4 h-100">
            <div class="card-header bg-dark text-white p-3 rounded-top-4 border-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-chat-dots me-2"></i> Diskusi Tindak Lanjut</h6>
                <small class="opacity-75">
                    @if($laporan->petugas)
                        Ditangani oleh: {{ $laporan->petugas->nama }}
                    @else
                        Menunggu Petugas...
                    @endif
                </small>
            </div>
            
            {{-- AREA CHAT --}}
            <div class="card-body bg-light" style="height: 450px; overflow-y: auto;">
                
                @if($laporan->tanggapans->isEmpty())
                    <div class="text-center mt-5 opacity-50">
                        <i class="bi bi-chat-square-text fs-1"></i>
                        <p>Belum ada tanggapan dari petugas.</p>
                    </div>
                @endif

                @foreach($laporan->tanggapans as $chat)
                    @if($chat->masyarakat_id)
                        <div class="d-flex justify-content-end mb-3">
                            <div class="card bg-danger text-white border-0 rounded-4 rounded-bottom-right-0 shadow-sm" style="max-width: 75%;">
                                <div class="card-body py-2 px-3">
                                    <p class="mb-0">{{ $chat->tanggapan }}</p>
                                    <div class="text-end mt-1">
                                        <small style="font-size: 10px; opacity: 0.8;">{{ $chat->created_at->format('H:i') }}</small>
                                        <i class="bi bi-check2-all ms-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="d-flex justify-content-start mb-3">
                            <div class="me-2">
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px; font-size: 12px;">
                                    {{ substr($chat->petugas->nama ?? 'SYG', 0, 2) }}
                                </div>  
                            </div>
                            <div class="card bg-white border-0 rounded-4 rounded-bottom-left-0 shadow-sm" style="max-width: 75%;">
                                <div class="card-body py-2 px-3">
                                    <small class="fw-bold text-danger mb-1 d-block">{{ $chat->petugas->nama ?? 'Petugas' }}</small>
                                    <p class="mb-0 text-dark">{{ $chat->tanggapan }}</p>
                                    <small class="text-muted d-block mt-1" style="font-size: 10px;">{{ $chat->created_at->format('H:i') }}</small>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach

            </div>

            <div class="card-footer bg-white p-3 rounded-bottom-4">
                <form action="{{ route('laporansaya.store', $laporan->id) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="tanggapan" class="form-control bg-light border-0 py-3" placeholder="Tulis balasan anda..." required>
                        <button class="btn btn-danger px-4" type="submit">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection