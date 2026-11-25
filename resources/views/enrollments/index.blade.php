@extends('layouts.app')

@section('title', 'Daftar Enrollment')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Daftar Enrollment</h1>
            <p class="text-secondary mb-0">
                Data peserta yang telah mendaftar kursus.
            </p>
        </div>

        <a href="{{ route('enrollments.create') }}"
            class="btn btn-primary">
            + Tambah Enrollment
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Peserta</th>
                            <th>Email</th>
                            <th>Nama Kursus</th>
                            <th>Tanggal Mulai</th>
                            <th>Status Enrollment</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{ $enrollment->participant->name }}
                                </td>
                                <td>
                                    {{ $enrollment->participant->email }}
                                </td>
                                <td>
                                    {{ $enrollment->course->name }}
                                </td>
                                <td>
                                    {{ $enrollment->course->start_date
                                        ? $enrollment->course->start_date->format('d-m-Y')
                                        : '-' }}
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ $enrollment->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">
                                    Belum ada data enrollment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
