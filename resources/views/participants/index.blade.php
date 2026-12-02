@extends('layouts.app')

@section('title', 'Data Peserta')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Data Peserta</h2>
            <p class="text-muted mb-0">Kelola seluruh data peserta KursusKu.</p>
        </div>
        <a href="{{ route('participants.create') }}" class="btn btn-primary">
            + Tambah Peserta
        </a>
    </div>

    <form action="{{ route('participants.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="q" class="form-control"
                   placeholder="Cari nama, email, atau telepon..."
                   value="{{ request('q') }}">
            <button class="btn btn-dark" type="submit">Cari</button>
            <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-peserta">
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($participants as $participant)
                        <tr>
                            <td>{{ $participants->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($participant->photo)
                                    <img src="{{ asset('storage/' . $participant->photo) }}"
                                         alt="Foto {{ $participant->name }}"
                                         width="55" height="55"
                                         style="object-fit:cover;border-radius:50%;">
                                @else
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                         style="width:55px;height:55px;">
                                        <span class="text-muted">N/A</span>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $participant->name }}</td>
                            <td>{{ $participant->email }}</td>
                            <td>{{ $participant->phone ?? '-' }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('participants.show', $participant) }}"
                                       class="btn btn-sm btn-info">Detail</a>
                                    <a href="{{ route('participants.edit', $participant) }}"
                                       class="btn btn-sm btn-warning">Edit</a>
                                    @if (auth()->user()->role === 'admin')
                                        <form action="{{ route('participants.destroy', $participant) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data peserta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $participants->links() }}
    </div>
</div>
@endsection
