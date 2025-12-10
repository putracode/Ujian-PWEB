@extends('layout.back')

@section('content')
    <div class="row">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">Laporan Masuk</h3>
                <h6 class="op-7 mb-2">Daftar pengaduan dari masyarakat</h6>
            </div>
            {{-- <div class="ms-md-auto py-2 py-md-0">
                <a href="#" class="btn btn-label-info btn-round me-2">Detail</a>
                <a href="#" class="btn btn-primary btn-round">Tambah Data</a>
            </div> --}}
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data Laporan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table" class="display table table-striped table-hover nowrap">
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
                            <tfoot>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th>Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Judul Laporan</th>
                                    <th>Status</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </tfoot>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.7/css/responsive.dataTables.min.css">
@endsection

@section('script')
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('laporan.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'pelapor',
                        name: 'masyarakats.nama' 
                    },
                    {
                        data: 'kategori',
                        name: 'kategoris.nama_kategori'
                    },
                    {
                        data: 'judul',
                        name: 'laporans.judul'
                    },
                    {
                        data: 'status',
                        name: 'laporans.status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        });
    </script>
@endsection
