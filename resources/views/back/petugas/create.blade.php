@extends('layout.back')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Tambah Petugas Baru</div>
                </div>
                <form action="{{ route('petugas.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group @error('nama') has-error @enderror">
                                    <label for="nama">Nama Petugas</label>
                                    <input type="text" class="form-control" name="nama" id="nama" 
                                           placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" />
                                    
                                    @error('nama')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group @error('telp') has-error @enderror">
                                    <label for="telp">No. Telepon</label>
                                    <input type="number" class="form-control" name="telp" id="telp" 
                                           placeholder="08xxxxxxxx" value="{{ old('telp') }}" />
                                    
                                    @error('telp')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group @error('email') has-error @enderror">
                                    <label for="email">Email (Untuk Login)</label>
                                    <input type="email" class="form-control" name="email" id="email" 
                                           placeholder="contoh@email.com" value="{{ old('email') }}" />
                                    
                                    @error('email')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group @error('password') has-error @enderror">
                                    <label for="password">Password</label>
                                    <input type="password" class="form-control" name="password" id="password" 
                                           placeholder="Minimal 6 karakter" />
                                    
                                    @error('password')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-action float-end">
                        <button type="submit" class="btn btn-success">Simpan</button>
                        <a href="{{ route('petugas.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection