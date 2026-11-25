@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-5 profile-modern">

    {{-- Header Profil --}}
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

    <div class="row g-4">

        {{-- Kolom Kiri: Identitas --}}
        <div class="col-lg-7">
            <div class="profile-modern-card h-100">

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

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="profile-field-label">
                            Nama Lengkap
                        </label>
                        <div class="profile-field-value">
                            {{ auth()->user()->name }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="profile-field-label">
                            Email Login
                        </label>
                        <div class="profile-field-value">
                            {{ auth()->user()->email }}
                        </div>
                        <small class="profile-help">
                            Email digunakan untuk masuk ke akun.
                        </small>
                    </div>

                    <div class="col-12">
                        <label class="profile-field-label">
                            Status Akun
                        </label>
                        <div class="profile-field-value">
                            <span class="profile-status">
                                Aktif
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="col-lg-5">

            {{-- Informasi Akses --}}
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
                    <span class="profile-status">
                        Aktif
                    </span>
                </div>

                <div class="profile-access-row">
                    <span>Status Login</span>
                    <strong>Sedang Login</strong>
                </div>

            </div>

            {{-- Keamanan --}}
            <div class="profile-modern-card">

                <span class="profile-eyebrow">SECURITY</span>

                <h5 class="profile-section-title mt-2">
                    Keamanan Akun
                </h5>

                <p class="profile-description">
                    Jaga keamanan akun KursusKu dengan menggunakan
                    password yang kuat dan tidak membagikannya
                    kepada orang lain.
                </p>

                <div class="profile-security-note">
                    Password akun Anda disimpan secara terenkripsi.
                    Jangan pernah membagikan password kepada siapa pun.
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
