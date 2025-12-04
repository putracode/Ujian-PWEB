<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/mazer/assets/css/main/app.css">
    <link rel="stylesheet" href="/mazer/assets/css/pages/auth.css">
    <link rel="shortcut icon" href="/mazer/assets/images/logo/favicon.svg" type="image/x-icon">
    <link rel="shortcut icon" href="/mazer/assets/images/logo/favicon.png" type="image/png">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>

        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "100000",
            "hideDuration": "100000",
            "timeOut": "100000",
            "extendedTimeOut": "100000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }

    </script>
</head>

<body>
    <div id="auth">

        <div class="row h-100">
            <div class="col-lg-5 col-12">
                <div id="auth-left">
                    <div class="auth-logo">
                        {{-- <a href="index.html"><img src="/mazer/assets/images/logo/logo.svg" alt="Logo"></a> --}}
                    </div>
                    <h1 class="auth-title">Log in.</h1>
                    <p class="auth-subtitle mb-5">Log in with your data that you entered during registration.</p>

                    <form action="/login" method="post">
                        @csrf
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="email"
                                class="form-control form-control-xl @error('email') is-invalid @enderror"
                                placeholder="Email" name="email" id="email" required autocomplete="off" value="{{ old('email') }}">
                            <div class="form-control-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="form-group position-relative has-icon-left">
                            <input type="password"
                                class="form-control form-control-xl @error('password') is-invalid @enderror"
                                placeholder="Password" name="password" id="password" required autocomplete="off" value="{{ old('password') }}">
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        {{-- <div class="form-check form-check-lg d-flex align-items-end">
                        <input class="form-check-input me-2" type="checkbox" value="" id="flexCheckDefault">
                        <label class="form-check-label text-gray-600" for="flexCheckDefault">
                            Keep me logged in
                        </label>
                    </div> --}}
                        {{-- <p><a class="font-bold" href="auth-forgot-password.html">Forgot password?</a></p> --}}
                        <button class="btn btn-block btn-lg shadow-lg mt-5" style="background-color: #E8505B; color: white;" type="submit">Log in</button>
                    </form>
                    <div class="text-center mt-5 text-sm fs-6">
                        <p class="text-gray-600">Don't have an account? <a href="/register" class="font-bold">Sign
                                up</a>.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right" class="d-flex justify-content-center align-items-center" style="background: #E8505B">
                    @if (session()->has('success'))
                    <script>
                        toastr.info("{!! Session::get('success') !!}")
                    </script>
                    @endif
                    @if (session()->has('error'))
                    <script>
                        toastr.error("{!! Session::get('error') !!}")
                    </script>
                    @endif
                    <img src="/img/loginbg.png" alt="" width="650" style="object-fit: cover">
                </div>
            </div>
        </div>

    </div>
</body>

</html>
