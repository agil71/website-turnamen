@extends('layouts.main')

@section('content')
<nav aria-label="breadcrumb" class="py-4">
    <div class="container">
        <ol class="breadcrumb mb-0" style="background: transparent;">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary text-decoration-none font-medium">Dashboard</a></li>
            <li class="breadcrumb-item text-muted">Tambah Turnamen</li>
        </ol>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="font-semibold mb-4"><i class="bi bi-plus-lg text-primary me-2"></i>Tambah Turnamen Baru</h5>
                    <form method="POST" action="{{ route('admin.tournaments.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Turnamen</label>
                            <input type="text" name="nama_turnamen" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Poster</label>
                            <input type="file" name="poster" class="form-control" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jadwal</label>
                            <input type="datetime-local" name="jadwal" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mode</label>
                            <input type="text" name="mode" class="form-control" placeholder="Contoh: 5 vs 5, Custom Mode" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hadiah</label>
                            <textarea name="hadiah" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Aturan</label>
                            <textarea name="aturan" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="aktif">Aktif</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection