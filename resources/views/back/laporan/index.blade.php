@extends('layout.back')

@section('content')
    <div class="row">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">Laporan Masuk</h3>
                <h6 class="op-7 mb-2">Daftar pengaduan dari masyarakat</h6>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data Laporan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table-laporan" class="display table table-striped table-hover nowrap">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th>Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Judul Laporan</th>
                                    <th>Status</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.0/css/dataTables.bootstrap5.min.css">
@endsection

@section('script')
    <script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.0/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#table-laporan').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('laporan.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'pelapor', name: 'masyarakat.nama' },
                    { data: 'kategori', name: 'kategori.nama_kategori' },
                    { data: 'judul', name: 'judul' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
            });
        });
    </script>
@endsection