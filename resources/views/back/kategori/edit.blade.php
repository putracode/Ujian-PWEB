@extends('layout.back')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Edit Kategori</div>
                </div>
                <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" autocomplete="off">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12">
                                {{-- Input Nama Kategori --}}
                                <div class="form-group @error('nama_kategori') has-error @enderror">
                                    <label for="nama_kategori">Nama Kategori</label>
                                    <input type="text" class="form-control" name="nama_kategori" id="nama_kategori" 
                                           placeholder="Masukkan nama kategori" 
                                           value="{{ old('nama_kategori', $kategori->nama_kategori) }}" />
                                    
                                    @error('nama_kategori')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-action float-end">
                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('kategori.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection