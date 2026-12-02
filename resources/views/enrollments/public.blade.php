@extends('layouts.app')

@section('title', 'Pendaftaran Kursus')

@section('content')
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">

                    <h2 class="fw-bold mb-2">Pendaftaran Kursus</h2>
                    <p class="text-muted mb-4">
                        Daftarkan diri Anda untuk mengikuti kursus di KursusKu.
                        Tidak perlu login untuk melakukan pendaftaran.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Pendaftaran belum berhasil.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($courses->isEmpty())
                        <div class="alert alert-warning">
                            Saat ini belum ada kursus yang tersedia.
                        </div>
                    @else
                        <form action="{{ route('public-registration.store') }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama Lengkap
                                </label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name') }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Email
                                </label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email') }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nomor Telepon
                                </label>
                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Foto Peserta
                                </label>
                                <input type="file"
                                       name="photo"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.webp">
                                <small class="text-muted">
                                    Format JPG, JPEG, PNG, atau WEBP.
                                    Maksimal 2 MB.
                                </small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Pilih Kursus
                                </label>
                                <select name="course_id"
                                        class="form-select"
                                        required>
                                    <option value="">-- Pilih Kursus --</option>

                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}"
                                            @selected(old('course_id') == $course->id)>
                                            {{ $course->code }} -
                                            {{ $course->name }}
                                            (Sisa kuota:
                                            {{ $course->quota - $course->enrollments_count }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Daftar Sekarang
                            </button>

                            <a href="{{ route('home') }}"
                               class="btn btn-outline-secondary">
                                Kembali
                            </a>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
