@extends('layouts.main')

@section('content')
<nav aria-label="breadcrumb" class="py-4">
    <div class="container">
        <ol class="breadcrumb mb-0" style="background: transparent;">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary text-decoration-none font-medium">Dashboard</a></li>
            <li class="breadcrumb-item text-muted">Edit Turnamen</li>
        </ol>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="font-semibold mb-4"><i class="bi bi-pencil text-primary me-2"></i>Edit Turnamen</h5>
                    <form method="POST" action="{{ route('admin.tournaments.update', $tournament) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Nama Turnamen</label>
                            <input type="text" name="nama_turnamen" class="form-control" value="{{ $tournament->nama_turnamen }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Poster Baru</label>
                            <input type="file" name="poster" class="form-control" accept="image/*">
                            @if($tournament->poster)
                            <div class="text-muted mt-1" style="font-size: 0.8125rem;">Poster saat ini: {{ $tournament->poster }}</div>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jadwal</label>
                            <input type="datetime-local" name="jadwal" class="form-control" value="{{ $tournament->jadwal->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="{{ $tournament->lokasi }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mode</label>
                            <input type="text" name="mode" class="form-control" value="{{ $tournament->mode }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hadiah</label>
                            <textarea name="hadiah" class="form-control" rows="2" required>{{ $tournament->hadiah }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Aturan</label>
                            <textarea name="aturan" class="form-control" rows="4" required>{{ $tournament->aturan }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="aktif" {{ $tournament->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="selesai" {{ $tournament->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Update
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection