@extends('layouts.main')

@section('content')
<nav aria-label="breadcrumb" class="py-4">
    <div class="container">
        <ol class="breadcrumb mb-0" style="background: transparent;">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary text-decoration-none font-medium">Dashboard</a></li>
            <li class="breadcrumb-item text-muted">Peserta - {{ $tournament->nama_turnamen }}</li>
        </ol>
    </div>
</nav>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="font-semibold mb-1">Daftar Peserta</h5>
            <p class="text-muted mb-0" style="font-size: 0.875rem;">{{ $tournament->nama_turnamen }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if($teams->isEmpty())
            <p class="text-muted text-center py-5 mb-0">Belum ada tim yang mendaftar</p>
            @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-3 px-4">Nama Tim</th>
                            <th class="text-muted fw-semibold py-3">WA Kapten</th>
                            <th class="text-muted fw-semibold py-3">Bukti Bayar</th>
                            <th class="text-muted fw-semibold py-3">Detail</th>
                            <th class="text-muted fw-semibold py-3">Status</th>
                            <th class="text-muted fw-semibold py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teams as $team)
                        <tr class="border-bottom">
                            <td class="py-3 px-4">
                                <div class="font-medium">{{ $team->nama_tim }}</div>
                                <div class="text-muted" style="font-size: 0.8125rem;">{{ $team->members->count() }} pemain</div>
                            </td>
                            <td class="py-3">
                                <button class="btn btn-outline btn-sm copy-wa" data-wa="{{ $team->no_wa_kapten }}">
                                    <i class="bi bi-clipboard"></i> {{ $team->no_wa_kapten }}
                                </button>
                            </td>
                            <td class="py-3">
                                <a href="{{ asset('storage/' . $team->bukti_pembayaran) }}" target="_blank" class="btn btn-outline btn-sm">
                                    <i class="bi bi-image"></i> Lihat
                                </a>
                            </td>
                            <td class="py-3">
                                <button type="button" class="btn btn-outline btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $team->id }}">
                                    <i class="bi bi-person-lines-fill"></i>
                                </button>
                            </td>
                            <td class="py-3">
                                @if($team->status_verifikasi === 'menunggu')
                                <span class="badge" style="background: #fef3c7; color: #d97706;">Menunggu</span>
                                @elseif($team->status_verifikasi === 'diverifikasi')
                                <span class="badge success">Diverifikasi</span>
                                @else
                                <span class="badge error">Ditolak</span>
                                @endif
                            </td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    @if($team->status_verifikasi !== 'diverifikasi')
                                    <form method="POST" action="{{ route('admin.participants.verify', $team) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm" style="background: #dcfce7; color: #16a34a; border-radius: 8px;">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    </form>
                                    @endif
                                    
                                    @if($team->status_verifikasi !== 'ditolak')
                                    <button type="button" class="btn btn-sm" style="background: #fee2e2; color: #dc2626; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $team->id }}">
                                        <i class="bi bi-x"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modals - Ditempatkan di luar table -->
@foreach($teams as $team)
<div class="modal fade" id="detailModal{{ $team->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-bottom">
                <h6 class="font-semibold modal-title">Detail Tim - {{ $team->nama_tim }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">Nama Tim</p>
                        <p class="font-medium mb-0">{{ $team->nama_tim }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">WA Kapten</p>
                        <p class="font-medium mb-0">{{ $team->no_wa_kapten }}</p>
                    </div>
                </div>
                <p class="text-muted mb-2" style="font-size: 0.75rem;">Daftar Pemain</p>
                <div class="table-responsive">
                    <table class="table table-bordered" style="border-radius: 10px; overflow: hidden;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th class="text-muted fw-semibold py-2">Nama Pemain</th>
                                <th class="text-muted fw-semibold py-2">ID Free Fire</th>
                                <th class="text-muted fw-semibold py-2">Posisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($team->members as $member)
                            <tr>
                                <td class="py-2">{{ $member->nama_pemain }}</td>
                                <td class="py-2 font-medium">{{ $member->id_free_fire }}</td>
                                <td class="py-2">{{ $member->posisi }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="rejectModal{{ $team->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-bottom">
                <h6 class="font-semibold modal-title">Tolak Tim - {{ $team->nama_tim }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.participants.reject', $team) }}">
                @csrf
                <div class="modal-body">
                    <div class="alert" style="background: #fef3c7; border: 1px solid #fde68a; color: #d97706; border-radius: 10px;">
                        <i class="bi bi-info-circle me-2"></i>
                        Tim akan ditandai sebagai ditolak. Peserta dapat memperbaiki data dan mengajukan ulang.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan</label>
                        <textarea name="alasan_penolakan" class="form-control" rows="3" required placeholder="Masukkan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm" style="background: var(--error); color: white; border-radius: 10px;">Tolak Tim</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection

@section('scripts')
<script>
document.querySelectorAll('.copy-wa').forEach(button => {
    button.addEventListener('click', function() {
        const wa = this.getAttribute('data-wa');
        navigator.clipboard.writeText(wa).then(() => {
            alert('Nomor WA disalin: ' + wa);
        });
    });
});
</script>
@endsection