@extends('layouts.main')

@section('content')
<nav aria-label="breadcrumb" class="py-4">
    <div class="container">
        <ol class="breadcrumb mb-0" style="background: transparent;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-primary text-decoration-none font-medium">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tournaments.show', $tournament) }}" class="text-primary text-decoration-none font-medium">{{ $tournament->nama_turnamen }}</a></li>
            <li class="breadcrumb-item text-muted">Daftar</li>
        </ol>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <h4 class="font-semibold mb-1">Daftar Tim</h4>
                    <p class="text-muted mb-4">{{ $tournament->nama_turnamen }}</p>
                    
                    @if(session()->has('error'))
                    <div class="alert d-flex align-items-center gap-2 mb-4" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 12px; padding: 1rem;">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        {{ session('error') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('teams.store', $tournament) }}" enctype="multipart/form-data">
                        @csrf
                        
                        <h6 class="font-semibold mb-3" style="color: var(--dark);">Informasi Tim</h6>
                        <div class="mb-3">
                            <label class="form-label">Nama Tim</label>
                            <input type="text" name="nama_tim" class="form-control" value="{{ old('nama_tim') }}" placeholder="Contoh: Neon Squad" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp Kapten</label>
                            <input type="text" name="no_wa_kapten" class="form-control" placeholder="081234567890" value="{{ old('no_wa_kapten') }}" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required>
                            <div class="text-muted mt-1" style="font-size: 0.8125rem;">Upload bukti transfer pendaftaran</div>
                        </div>

                        <h6 class="font-semibold mb-3" style="color: var(--dark);">Anggota Tim (4 Pemain)</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Kapten</label>
                                <input type="text" name="kapten_nama" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ID Free Fire</label>
                                <input type="text" name="kapten_id" class="form-control" placeholder="123456789" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Anggota 1</label>
                                <input type="text" name="anggota1_nama" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ID Free Fire</label>
                                <input type="text" name="anggota1_id" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Anggota 2</label>
                                <input type="text" name="anggota2_nama" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ID Free Fire</label>
                                <input type="text" name="anggota2_id" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Anggota 3</label>
                                <input type="text" name="anggota3_nama" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ID Free Fire</label>
                                <input type="text" name="anggota3_id" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-2">
                            <i class="bi bi-check-circle"></i> Daftar Tim
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection