<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pengaduan Masyarakat</title>
    <link rel="stylesheet" href="/mazer/assets/css/main/app.css">
    <link rel="stylesheet" href="/mazer/assets/css/pages/auth.css">
    <link rel="shortcut icon" href="/mazer/assets/images/logo/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon" href="/mazer/assets/images/logo/favicon.png" type="image/png">
</head>

<body>
    <div id="auth">

        <div class="row h-100">
            <div class="col-lg-5 col-12">
                <div id="auth-left">
                    {{-- <div class="auth-logo">
                        <a href="index.html"><img src="/mazer/assets/images/logo/logo.svg" alt="Logo"></a>
                    </div> --}}
                    <h1 class="auth-title">Sign Up.</h1>
                    <p class="auth-subtitle mb-5">Daftarkan diri anda untuk membuat pengaduan.</p>

                    <form action="/register" method="post">
                        @csrf
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="number" class="form-control form-control-xl @error('nik') is-invalid @enderror" 
                                placeholder="NIK" name="nik" id="nik" required value="{{ old('nik') }}">
                            <div class="form-control-icon">
                                <i class="bi bi-card-heading"></i>
                            </div>
                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="text" class="form-control form-control-xl @error('nama') is-invalid @enderror" 
                                placeholder="Nama Lengkap" name="nama" id="nama" required value="{{ old('nama') }}">
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="email" class="form-control form-control-xl @error('email') is-invalid @enderror" 
                                placeholder="Email" name="email" id="email" required value="{{ old('email') }}">
                            <div class="form-control-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password" class="form-control form-control-xl @error('password') is-invalid @enderror" 
                                placeholder="Password" name="password" id="password" required>
                            <div class="form-control-icon">
                                <i class="bi bi-lock"></i>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="number" class="form-control form-control-xl @error('telp') is-invalid @enderror" 
                                placeholder="No. Telepon" name="telp" id="telp" required value="{{ old('telp') }}">
                            <div class="form-control-icon">
                                <i class="bi bi-telephone"></i>
                            </div>
                            @error('telp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group position-relative has-icon-left mb-4">
                            <textarea class="form-control form-control-xl @error('alamat') is-invalid @enderror" 
                                name="alamat" id="alamat" rows="3" placeholder="Alamat Lengkap" required>{{ old('alamat') }}</textarea>
                            <div class="form-control-icon" style="top: 5px;"> 
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button class="btn btn-primary btn-block btn-lg shadow-lg mt-3" style="background-color: #E8505B; color: white;">Sign Up</button>
                    </form>

                    <div class="text-center mt-5 text-lg fs-6">
                        <p class='text-gray-600'>Sudah punya akun? <a href="/login" class="font-bold">Log in</a>.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right" class="d-flex align-items-center justify-content-center" style="background: #E8505B">
                    <img src="/img/registerbg.png" alt="" width="575" style="object-fit: cover">
                </div>
            </div>
        </div>

    </div>
</body>

</html>