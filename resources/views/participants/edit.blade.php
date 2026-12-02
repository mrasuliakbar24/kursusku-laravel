@extends('layouts.app')

@section('title', 'Edit Peserta')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-3">Edit Data Peserta</h2>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('participants.update', $participant) }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $participant->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $participant->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', $participant->phone) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label><br>
                            @if ($participant->photo)
                                <img src="{{ asset('storage/' . $participant->photo) }}"
                                     width="100" height="100"
                                     style="object-fit:cover;border-radius:10px;">
                            @else
                                <span class="text-muted">Belum ada foto.</span>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Ganti Foto (Opsional)</label>
                            <input type="file" name="photo" class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">
                            <small class="text-muted">JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('participants.index') }}"
                           class="btn btn-outline-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
