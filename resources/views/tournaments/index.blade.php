@extends('layouts.main')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.5)), url('https://wallpapercave.com/wp/wp9006390.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-7">
                <span class="badge bg-white text-dark mb-3 px-3 py-2" style="font-size: 0.875rem;">
                    <i class="bi bi-fire me-1"></i> Forum FFBG Samarinda
                </span>
                <h1 class="hero-title text-white">
                    Ngerasa jago main<br>
                    <span style="background: linear-gradient(135deg, #fff 0%, #ffd600 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Free Fire?</span><br>yok daftar!
                </h1>
                <p class="hero-subtitle text-white" style="opacity: 0.9;">
                    Turnamen Offline di Samarinda! Rebut hadiah puluhan juta rupiah!
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#turnamen" class="btn btn-light text-primary fw-semibold px-4 py-3">
                        <i class="bi bi-trophy me-2"></i>Lihat Turnamen
                    </a>
                </div>
                <div class="d-flex gap-4 mt-5">
                    <div class="text-center">
                        <div class="h2 fw-bold text-white">100+</div>
                        <div class="text-white" style="opacity: 0.8; font-size: 0.875rem;">Player</div>
                    </div>
                    <div class="text-center">
                        <div class="h2 fw-bold text-white">40+</div>
                        <div class="text-white" style="opacity: 0.8; font-size: 0.875rem;">Tim</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div id="tournamentCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-inner rounded-3 overflow-hidden shadow-lg" style="max-height: 320px;">
                        @if($tournaments->count() > 0)
                            @foreach($tournaments as $index => $tournament)
                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                @if($tournament->poster && file_exists(public_path('storage/' . $tournament->poster)))
                                <img src="{{ asset('storage/' . $tournament->poster) }}" class="d-block w-100" alt="{{ $tournament->nama_turnamen }}" style="height: 320px; width: 100%; object-fit: fill;">
                                @else
                                <div class="d-flex align-items-center justify-content-center text-white" style="height: 320px; background: linear-gradient(135deg, #ff6b00 0%, #ffd600 100%);">
                                    <div class="text-center p-4">
                                        <i class="bi bi-fire fs-1"></i>
                                        <div class="fw-bold mt-2">{{ $tournament->nama_turnamen }}</div>
                                        <small>{{ $tournament->jadwal->format('d F Y') }}</small>
                                    </div>
                                </div>
                                @endif
                                <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.7); border-radius: 10px; padding: 10px; bottom: 10px;">
                                    <h5 class="mb-1">{{ $tournament->nama_turnamen }}</h5>
                                    <small>{{ $tournament->jadwal->format('d F Y') }}</small>
                                </div>
                            </div>
                            @endforeach
                        @else
                        <div class="carousel-item active">
                            <div class="d-flex align-items-center justify-content-center text-white" style="height: 320px; background: linear-gradient(135deg, #ff6b00 0%, #ffd600 100%);">
                                <div class="text-center p-4">
                                    <i class="bi bi-trophy fs-1"></i>
                                    <div class="fw-bold mt-2">FFBG Championship</div>
                                    <small>Segera Hadir</small>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex align-items-center justify-content-center text-white" style="height: 320px; background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);">
                                <div class="text-center p-4">
                                    <i class="bi bi-fire fs-1"></i>
                                    <div class="fw-bold mt-2">Weekly Tournament</div>
                                    <small>Setiap Minggu</small>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex align-items-center justify-content-center text-white" style="height: 320px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                <div class="text-center p-4">
                                    <i class="bi bi-calendar-event fs-1"></i>
                                    <div class="fw-bold mt-2">Grand Final</div>
                                    <small>Bulan Ini</small>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Tournament Section -->
<section id="turnamen" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Turnamen <span class="text-primary">Aktif</span></h2>
            <p class="text-muted">Ikuti berbagai tournament menarik dengan hadiah menarik dan kompetisi yang seru</p>
        </div>
        
        @if($tournaments->isEmpty())
        <div class="card p-5 text-center border-0 shadow-sm">
            <i class="bi bi-trophy fs-1 text-muted"></i>
            <h5 class="mt-3 text-muted">Belum ada turnamen tersedia</h5>
        </div>
        @else
        <div class="row g-4">
            @foreach($tournaments as $tournament)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    @if($tournament->poster && file_exists(public_path('storage/' . $tournament->poster)))
                    <img src="{{ asset('storage/' . $tournament->poster) }}" class="card-img-top" alt="{{ $tournament->nama_turnamen }}" style="height: 180px; object-fit: cover;">
                    @else
                    <div class="d-flex align-items-center justify-content-center bg-gradient text-white" style="height: 180px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="bi bi-controller fs-1"></i>
                    </div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">{{ $tournament->status }}</span>
                            <small class="text-muted"><i class="bi bi-people me-1"></i> - peserta</small>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: var(--dark);">{{ $tournament->nama_turnamen }}</h5>
                        <p class="text-muted small mb-3">{{ Str::limit($tournament->hadiah, 80) }}</p>
                        <div class="d-flex align-items-center gap-2 text-muted mb-3" style="font-size: 0.875rem;">
                            <i class="bi bi-calendar3"></i>
                            <span>{{ $tournament->jadwal->format('d F Y') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-muted mb-3" style="font-size: 0.875rem;">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $tournament->lokasi }}</span>
                        </div>
                        <a href="{{ route('tournaments.show', $tournament) }}" class="btn btn-primary w-100">
                            Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

@endsection

@section('scripts')
<style>
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1) !important;
}
</style>
@endsection