<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Pengaduan Masyarakat</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
        <div class="container">

            <a class="navbar-brand fw-bold text-danger fs-3" href="/lapor">SINAR</a>

            <div class="dropdown ms-auto">
                <a class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2 text-secondary fw-bold border" style="width: 45px; height: 45px;">
                        {{ substr(Auth::user()->masyarakat->nama ?? 'SYG', 0, 2) }}
                    </div>
                    <div class="d-none d-md-block text-end lh-1">
                        <span class="d-block fw-bold">{{ Auth::user()->masyarakat->nama ?? 'Sayang' }}</span>
                        <small class="text-secondary" style="font-size: 0.8rem;">{{ ucfirst(Auth::user()->role ?? 'Masyarakat') }}</small>
                    </div>
                </a>
                
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                    <li><h6 class="dropdown-header">Halo, {{ Auth::user()->masyarakat->nama ?? 'Sayang' }}!</h6></li>
                    {{-- <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Profil Saya</a></li> --}}
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="bg-danger min-vh-100 pb-5">
        <div class="container border-bottom border-white border-opacity-25">
            <div class="py-3">
                <a href="/lapor" class="text-decoration-none text-white fw-bold me-4 {{ Request::is('lapor') ? 'text-opacity-100' : 'text-opacity-75' }}">
                    <i class="bi bi-megaphone me-1"></i> Lapor
                </a>
                <a href="/laporan-saya" class="text-decoration-none text-white fw-bold {{ Request::is('laporan-saya') ? 'text-opacity-100' : 'text-opacity-75' }}">
                    <i class="bi bi-file-earmark-text me-1"></i> Laporan saya
                </a>
            </div>
        </div>

        <div class="container text-center text-white py-5">
            <h2 class="fw-bold mb-2">Layanan Pengaduan Masyarakat</h2>
            <p class="mb-0 text-white-50">Sampaikan laporan Anda langsung kepada pemerintah yang berwenang</p>
        </div>

        <div class="container">
            @yield('content')
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>