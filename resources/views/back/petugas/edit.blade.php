@extends('layout.back')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Edit Data Petugas</div>
                </div>
                <form action="{{ route('petugas.update', $petugas->id) }}" method="POST" autocomplete="off">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            {{-- KOLOM KIRI: Data Diri --}}
                            <div class="col-md-6">
                                <div class="form-group @error('nama') has-error @enderror">
                                    <label for="nama">Nama Petugas</label>
                                    <input type="text" class="form-control" name="nama" id="nama" 
                                           placeholder="Masukkan nama lengkap" 
                                           value="{{ old('nama', $petugas->nama) }}" />
                                    
                                    @error('nama')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group @error('telp') has-error @enderror">
                                    <label for="telp">No. Telepon</label>
                                    <input type="number" class="form-control" name="telp" id="telp" 
                                           placeholder="08xxxxxxxx" 
                                           value="{{ old('telp', $petugas->telp) }}" />
                                    
                                    @error('telp')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- KOLOM KANAN: Akun Login --}}
                            <div class="col-md-6">
                                <div class="form-group @error('email') has-error @enderror">
                                    <label for="email">Email</label>
                                    {{-- Mengambil email dari relasi user --}}
                                    <input type="email" class="form-control" name="email" id="email" 
                                           placeholder="contoh@email.com" 
                                           value="{{ old('email', $petugas->user->email) }}" />
                                    
                                    @error('email')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group @error('password') has-error @enderror">
                                    <label for="password">Password Baru</label>
                                    <input type="password" class="form-control" name="password" id="password" 
                                           placeholder="Kosongkan jika tidak ingin mengubah password" />
                                    <small class="form-text text-muted">Isi hanya jika ingin mengganti password login.</small>
                                    
                                    @error('password')
                                        <small class="form-text text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-action float-end">
                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('petugas.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection