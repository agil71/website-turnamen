@extends('layouts.main')

@section('content')
<nav aria-label="breadcrumb" class="py-4">
    <div class="container">
        <ol class="breadcrumb mb-0" style="background: transparent;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-primary text-decoration-none font-medium">Beranda</a></li>
            <li class="breadcrumb-item text-muted">{{ $tournament->nama_turnamen }}</li>
        </ol>
    </div>
</nav>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            @if($tournament->poster && file_exists(public_path('storage/' . $tournament->poster)))
            <div class="card mb-4">
                <img src="{{ asset('storage/' . $tournament->poster) }}" class="w-100" alt="{{ $tournament->nama_turnamen }}" style="max-height: 600px; object-fit: contain; background: var(--gray-100);">
            </div>
            @else
            <div class="card mb-4">
                <div class="d-flex align-items-center justify-content-center bg-light" style="height: 400px;">
                    <div class="text-center">
                        <i class="bi bi-controller fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">Tidak ada poster</p>
                    </div>
                </div>
            </div>
            @endif
            
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h2 class="font-semibold mb-2" style="color: var(--dark);">{{ $tournament->nama_turnamen }}</h2>
                            <span class="badge">{{ $tournament->status }}</span>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center gap-3" style="color: var(--gray);">
                                <div class="d-flex align-items-center justify-content-center bg-light rounded-xl" style="width: 44px; height: 44px;">
                                    <i class="bi bi-clock fs-5"></i>
                                </div>
                                <div>
                                    <div class="text-muted" style="font-size: 0.8125rem;">Jadwal</div>
                                    <div class="font-medium">{{ $tournament->jadwal->format('d F Y, H:i') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center gap-3" style="color: var(--gray);">
                                <div class="d-flex align-items-center justify-content-center bg-light rounded-xl" style="width: 44px; height: 44px;">
                                    <i class="bi bi-geo-alt fs-5"></i>
                                </div>
                                <div>
                                    <div class="text-muted" style="font-size: 0.8125rem;">Lokasi</div>
                                    <div class="font-medium">{{ $tournament->lokasi }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($tournament->mode)
                    <div class="mb-4">
                        <h5 class="font-semibold mb-3"><i class="bi bi-controller text-primary me-2"></i>Mode</h5>
                        <p style="color: var(--dark); white-space: pre-line;">{{ $tournament->mode }}</p>
                    </div>
                    @endif
                    
                    <hr>
                    
                    <div class="mb-4">
                        <h5 class="font-semibold mb-3"><i class="bi bi-gift text-primary me-2"></i>Hadiah</h5>
                        <p style="color: var(--dark); white-space: pre-line;">{{ $tournament->hadiah }}</p>
                    </div>
                    
                    <div>
                        <h5 class="font-semibold mb-3"><i class="bi bi-book text-primary me-2"></i>Aturan</h5>
                        <p style="color: var(--dark); white-space: pre-line;">{{ $tournament->aturan }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card mb-4 sticky-top" style="top: 100px;">
                <div class="card-body text-center">
                    <h5 class="font-semibold mb-2">Daftar Sekarang</h5>
                    <p class="text-muted mb-4" style="font-size: 0.875rem;">Lengkapi data tim kamu untuk mengikuti turnamen ini!</p>
                    <a href="{{ route('teams.create', $tournament) }}" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> Daftar Tim
                    </a>
                    <hr>
                    <a href="{{ route('status') }}" class="btn btn-outline w-100">
                        <i class="bi bi-search"></i> Cek Status
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection