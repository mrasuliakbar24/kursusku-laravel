
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - KursusKu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="forgot-page">

    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

        <div class="forgot-card">

            <div class="forgot-header">
                <h3>Lupa Password?</h3>
                <p>
                    Masukkan email akun Anda untuk mendapatkan
                    tautan reset password.
                </p>
            </div>

            @if(session('success'))
                <div class="forgot-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="forgot-alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        required
                    >
                </div>

                <button class="btn btn-primary w-100 py-2" type="submit">
                    Kirim Tautan Reset
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="forgot-link">
                    Kembali ke Login
                </a>
            </div>

            <div class="forgot-footer text-center mt-4">
                KursusKu &copy; {{ date('Y') }}
            </div>

        </div>
    </div>

</body>
</html>
