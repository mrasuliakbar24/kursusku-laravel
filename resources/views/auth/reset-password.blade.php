
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - KursusKu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="forgot-page">

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

    <div class="forgot-card">

        <div class="forgot-header">
            <h3>Buat Password Baru</h3>
            <p>
                Masukkan password baru untuk akun Anda.
                Pastikan password mudah diingat dan aman.
            </p>
        </div>

        @if($errors->any())
            <div class="forgot-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Alamat Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $email) }}"
                    placeholder="Masukkan email Anda"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Password Baru
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password baru"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                Simpan Password Baru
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
