@extends('layouts.main')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-semibold mb-1">Dashboard Admin</h4>
            <p class="text-muted">Kelola tournaments dan peserta</p>
        </div>
        <a href="{{ route('admin.tournaments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Turnamen
        </a>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card" style="background: linear-gradient(135deg, var(--primary) 0%, #818cf8 100%);">
                <div class="card-body text-center text-white">
                    <i class="bi bi-trophy fs-2"></i>
                    <h2 class="font-semibold mt-2 mb-0">{{ $tournaments->count() }}</h2>
                    <div style="opacity: 0.9;">Total Turnamen</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle fs-2" style="color: var(--success);"></i>
                    <h2 class="font-semibold mt-2 mb-0" style="color: var(--success);">{{ $tournaments->where('status', 'aktif')->count() }}</h2>
                    <div class="text-muted">Turnamen Aktif</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-check2-all fs-2 text-muted"></i>
                    <h2 class="font-semibold mt-2 mb-0 text-muted">{{ $tournaments->where('status', 'selesai')->count() }}</h2>
                    <div class="text-muted">Turnamen Selesai</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="font-semibold mb-4">Daftar Turnamen</h5>
            @if($tournaments->isEmpty())
            <p class="text-muted text-center py-4 mb-0">Belum ada tournaments</p>
            @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr class="border-bottom">
                            <th class="text-muted fw-semibold py-3">Nama</th>
                            <th class="text-muted fw-semibold py-3">Jadwal</th>
                            <th class="text-muted fw-semibold py-3">Status</th>
                            <th class="text-muted fw-semibold py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tournaments as $tournament)
                        <tr class="border-bottom">
                            <td class="font-medium py-3">{{ $tournament->nama_turnamen }}</td>
                            <td class="py-3" style="color: var(--gray);">{{ $tournament->jadwal->format('d F Y, H:i') }}</td>
                            <td class="py-3">
                                @if($tournament->status === 'aktif')
                                <span class="badge success">Aktif</span>
                                @else
                                <span class="badge gray">Selesai</span>
                                @endif
                            </td>
                            <td class="py-3">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.tournaments.edit', $tournament) }}" class="btn btn-outline btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('admin.participants.index', $tournament) }}" class="btn btn-outline btn-sm">
                                        <i class="bi bi-people"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline btn-sm" style="color: #ef4444;" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $tournament->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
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

@foreach($tournaments as $tournament)
<div class="modal fade" id="deleteModal{{ $tournament->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header border-bottom">
                <h6 class="font-semibold modal-title">Hapus Turnamen</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle fs-1" style="color: #ef4444;"></i>
                <p class="mt-3 mb-0">Yakin hapus<br><strong>{{ $tournament->nama_turnamen }}</strong>?</p>
                <p class="text-muted mt-2" style="font-size: 0.8125rem;">Semua peserta juga dihapus.</p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('admin.tournaments.destroy', $tournament) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm" style="background: #ef4444; color: white; border-radius: 8px;">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection