@extends('layout.user')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-dark text-white p-4 rounded-top-4 border-0">
                <h5 class="mb-0 fw-bold">Sampaikan Laporan Anda</h5>
            </div>
            
            <div class="card-body p-4 bg-white rounded-bottom-4">
                <form action="#" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <input type="text" name="judul" class="form-control py-3 bg-light border-0" placeholder="Ketik Judul Laporan Anda *" required>
                    </div>

                    <div class="mb-3">
                        <textarea name="isi_laporan" rows="5" class="form-control py-3 bg-light border-0" placeholder="Ketik Isi Laporan Anda *" required></textarea>
                    </div>

                    <div class="mb-3">
                        <input type="text" name="lokasi" class="form-control py-3 bg-light border-0" placeholder="Ketik Lokasi Kejadian *">
                    </div>

                    <div class="mb-3">
                        <select name="kategori_id" class="form-select py-3 bg-light border-0" required>
                            <option value="" selected disabled>Pilih Kategori Laporan Anda</option>
                            <option value="1">Infrastruktur</option>
                            <option value="2">Kebersihan</option>
                            <option value="3">Keamanan</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary small">Upload Lampiran (Foto)</label>
                        <input type="file" name="foto" class="form-control bg-light border-0">
                    </div>

                    <button type="submit" class="btn btn-danger text-white fw-bold w-100 py-3 mt-2 shadow-sm">
                        LAPOR!
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection