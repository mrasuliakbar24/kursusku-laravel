<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KursusKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="login-page">

<div class="container">
    <div class="card login-card shadow-lg mx-auto">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h2 class="login-brand">KursusKu</h2>
                <p class="text-secondary">Silakan login ke akun Anda</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                        autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <div class="input-group">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>

                        <button
                            class="btn btn-outline-secondary"
                            type="button"
                            onclick="togglePassword()">
                            <span id="eyeText">Lihat</span>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <div class="form-check">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="form-check-input"
                            id="remember">

                        <label class="form-check-label" for="remember">
                            Remember Me
                        </label>
                    </div>

                    <a href="{{ route('password.request') }}"
                       class="login-link text-decoration-none">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    Login
                </button>
            </form>

            <p class="text-center mt-4 mb-0 login-footer">
                &copy; 2026 KursusKu
            </p>

        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeText = document.getElementById('eyeText');

        if (password.type === 'password') {
            password.type = 'text';
            eyeText.textContent = 'Sembunyikan';
        } else {
            password.type = 'password';
            eyeText.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>
