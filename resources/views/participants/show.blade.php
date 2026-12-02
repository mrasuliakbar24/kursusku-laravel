@extends('layouts.app')

@section('title', 'Detail Peserta')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="fw-bold mb-4">Detail Peserta</h2>

            <div class="text-center mb-4">
                @if ($participant->photo)
                    <img src="{{ asset('storage/' . $participant->photo) }}"
                         width="140" height="140"
                         style="object-fit:cover;border-radius:50%;">
                @else
                    <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center"
                         style="width:140px;height:140px;">
                        Foto belum tersedia
                    </div>
                @endif
            </div>

            <table class="table">
                <tr>
                    <th width="180">Nama</th>
                    <td>{{ $participant->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $participant->email }}</td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td>{{ $participant->phone ?? '-' }}</td>
                </tr>
            </table>

            <h5 class="fw-bold mt-4">Kursus yang Diikuti</h5>

            @forelse ($participant->enrollments as $enrollment)
                <div class="border rounded p-3 mb-2">
                    <strong>{{ $enrollment->course->name }}</strong>
                    <div class="text-muted small">
                        Kode: {{ $enrollment->course->code }}
                        | Status: {{ $enrollment->status }}
                    </div>
                </div>
            @empty
                <p class="text-muted">Peserta belum mengikuti kursus.</p>
            @endforelse

            <a href="{{ route('participants.index') }}"
               class="btn btn-outline-secondary mt-3">Kembali</a>
            <a href="{{ route('participants.edit', $participant) }}"
               class="btn btn-warning mt-3">Edit Peserta</a>
        </div>
    </div>
</div>
@endsection
