@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-5 profile-modern">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <span class="profile-eyebrow">MY PROFILE</span>
            <h2 class="profile-main-title">Profil Saya</h2>
            <p class="profile-description">
                Perbarui dan lihat informasi akun KursusKu Anda.
            </p>
        </div>

        <a href="{{ route('home') }}" class="btn btn-outline-primary">
            Kembali ke Dashboard
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('success_password'))
        <div class="alert alert-success">
            {{ session('success_password') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- Identitas dan Edit Profil --}}
        <div class="col-lg-7">
            <div class="profile-modern-card">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="profile-modern-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <h5 class="mb-1 profile-section-title">
                            Identitas & Kontak
                        </h5>
                        <p class="profile-description mb-0">
                            Informasi identitas akun pengguna.
                        </p>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Lengkap
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', auth()->user()->name) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Email Login
                        </label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', auth()->user()->email) }}"
                               required>
                        <small class="text-muted">
                            Email ini digunakan untuk masuk ke akun.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Status Akun
                        </label>
                        <div>
                            <span class="profile-status">Aktif</span>
                        </div>
                    </div>

                    <button type="submit"
                            class="btn text-white mt-2"
                            style="background:#8B1E3F;">
                        Simpan Perubahan Profil
                    </button>
                </form>

            </div>
        </div>

        {{-- Informasi Akses dan Keamanan --}}
        <div class="col-lg-5">

            <div class="profile-modern-card mb-4">
                <span class="profile-eyebrow">ACCOUNT ACCESS</span>

                <h5 class="profile-section-title mt-2">
                    Informasi Akses
                </h5>

                <div class="profile-access-row">
                    <span>Role</span>
                    <span class="profile-role-badge">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>

                <div class="profile-access-row">
                    <span>Status</span>
                    <span class="profile-status">Aktif</span>
                </div>

                <div class="profile-access-row">
                    <span>Status Login</span>
                    <strong>Sedang Login</strong>
                </div>
            </div>

            <div class="profile-modern-card">
                <span class="profile-eyebrow">SECURITY</span>

                <h5 class="profile-section-title mt-2">
                    Keamanan Akun
                </h5>

                <p class="profile-description">
                    Gunakan password yang kuat dan jangan membagikannya
                    kepada orang lain.
                </p>

                <div class="profile-security-note">
                    Password akun Anda disimpan secara terenkripsi.
                    Jangan pernah membagikan password kepada siapa pun.
                </div>
            </div>

        </div>
    </div>

    {{-- Form Ubah Password --}}
    <div class="profile-modern-card mt-4">

        <span class="profile-eyebrow">CHANGE PASSWORD</span>

        <h5 class="profile-section-title mt-2">
            Ubah Password
        </h5>

        <p class="profile-description">
            Masukkan password lama sebelum membuat password baru.
        </p>

        <form action="{{ route('profile.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Password Lama
                </label>
                <input type="password"
                       name="current_password"
                       class="form-control"
                       autocomplete="current-password"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Password Baru
                </label>
                <input type="password"
                       name="password"
                       class="form-control"
                       minlength="8"
                       autocomplete="new-password"
                       required>
                <small class="text-muted">
                    Minimal 8 karakter.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Konfirmasi Password Baru
                </label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       minlength="8"
                       autocomplete="new-password"
                       required>
            </div>

            <button type="submit"
                    class="btn text-white"
                    style="background:#8B1E3F;">
                Ubah Password
            </button>
        </form>

    </div>

</div>
@endsection
