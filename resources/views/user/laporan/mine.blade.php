@extends('layout.user')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-danger text-white p-4 rounded-top-4 border-0">
                <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i> Riwayat Laporan Saya</h5>
            </div>
            <div class="card-body p-4 bg-white rounded-bottom-4">
                
                @if($laporan->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-folder-x fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Anda belum pernah membuat laporan.</p>
                        <a href="/lapor" class="btn btn-warning text-white fw-bold mt-2">Buat Laporan Baru</a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Judul Laporan</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporan as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-bold">{{ Str::limit($row->judul, 30) }}</td>
                                    <td><span class="badge bg-secondary">{{ $row->kategori->nama_kategori }}</span></td>
                                    <td>{{ $row->created_at->format('d M Y') }}</td>
                                    <td>
                                        @if($row->status == 'Pending') 
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($row->status == 'Proses') 
                                            <span class="badge bg-info">Proses</span>
                                        @else 
                                            <span class="badge bg-success">Selesai</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('laporansaya.show', $row->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection