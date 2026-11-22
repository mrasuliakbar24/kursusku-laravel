@extends('layouts.app')

@section('title', 'Form Enrollment')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h1 class="h3 mb-3">Form Pendaftaran Kursus</h1>
                    <p class="text-secondary">
                        Pilih peserta dan kursus yang ingin diikuti.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('enrollments.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="participant_id" class="form-label">
                                Nama Peserta
                            </label>

                            <select name="participant_id" id="participant_id"
                                class="form-select" required>
                                <option value="">-- Pilih Peserta --</option>

                                @foreach ($participants as $participant)
                                    <option value="{{ $participant->id }}"
                                        @selected(old('participant_id') == $participant->id)>
                                        {{ $participant->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="course_id" class="form-label">
                                Pilih Kursus
                            </label>

                            <select name="course_id" id="course_id"
                                class="form-select" required>
                                <option value="">-- Pilih Kursus --</option>

                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}"
                                        @selected(old('course_id') == $course->id)>
                                        {{ $course->code }} - {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Daftarkan Peserta
                        </button>

                        <a href="{{ route('enrollments.index') }}"
                            class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
