@extends('layouts.main')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-trophy"></i> Kelola Turnamen</h2>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Turnamen</h5>
            <a href="{{ route('admin.tournaments.create') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-circle"></i> Tambah Turnamen
            </a>
        </div>
        <div class="card-body">
            @if($tournaments->isEmpty())
            <div class="alert alert-info">Belum ada turnamen.</div>
            @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Turnamen</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tournaments as $tournament)
                        <tr>
                            <td>{{ $tournament->nama_turnamen }}</td>
                            <td>{{ $tournament->jadwal->format('d F Y, H:i') }}</td>
                            <td>
                                @if($tournament->status === 'aktif')
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Selesai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.tournaments.edit', $tournament) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('admin.participants.index', $tournament) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-people"></i> Peserta
                                </a>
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
@endsection