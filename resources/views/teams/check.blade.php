@extends('layouts.main')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h4 class="font-semibold mb-1">{{ $teams->first()->nama_tim }}</h4>
                        <p class="text-muted" style="font-size: 0.875rem;">Nomor WA: {{ $teams->first()->no_wa_kapten }}</p>
                    </div>

                    @foreach($teams as $team)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="font-semibold mb-1">{{ $team->tournament->nama_turnamen }}</h6>
                                <small class="text-muted">{{ $team->tournament->jadwal->format('d F Y') }}</small>
                            </div>
                            @if($team->status_verifikasi === 'menunggu')
                            <span class="badge" style="background: #fef3c7; color: #d97706;">
                                <i class="bi bi-clock"></i> Menunggu
                            </span>
                            @elseif($team->status_verifikasi === 'diverifikasi')
                            <span class="badge" style="background: #dcfce7; color: #16a34a;">
                                <i class="bi bi-check-circle"></i> Diverifikasi
                            </span>
                            @else
                            <span class="badge" style="background: #fee2e2; color: #dc2626;">
                                <i class="bi bi-x-circle"></i> Ditolak
                            </span>
                            @endif
                        </div>

                        @if($team->status_verifikasi === 'ditolak' && $team->alasan_penolakan)
                        <div class="alert mb-2 p-2" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 8px; font-size: 0.875rem;">
                            <i class="bi bi-exclamation-triangle"></i> <strong>Alasan Penolakan:</strong> {{ $team->alasan_penolakan }}
                        </div>
                        @endif

                        <details>
                            <summary class="text-primary" style="cursor: pointer; font-size: 0.875rem;">Lihat Anggota</summary>
                            <div class="table-responsive mt-2">
                                <table class="table table-borderless table-sm">
                                    <thead>
                                        <tr class="border-bottom">
                                            <th class="text-muted fw-semibold py-2">Nama</th>
                                            <th class="text-muted fw-semibold py-2">ID FF</th>
                                            <th class="text-muted fw-semibold py-2">Posisi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($team->members as $member)
                                        <tr class="border-bottom">
                                            <td class="py-2">{{ $member->nama_pemain }}</td>
                                            <td class="py-2" style="font-family: monospace; font-size: 0.875rem;">{{ $member->id_free_fire }}</td>
                                            <td class="py-2">
                                                @if($member->posisi === 'kapten')
                                                <span class="badge">Kapten</span>
                                                @else
                                                <span class="badge gray">Anggota</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </details>

                        @if($team->status_verifikasi === 'ditolak')
                        <div class="mt-3">
                            <a href="{{ route('teams.edit', $team) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Perbaiki Data & Ajukan Ulang
                            </a>
                        </div>
                        @endif
                    </div>
                    @endforeach

                    <div class="text-center mt-3">
                        <a href="{{ route('status') }}" class="btn btn-outline">
                            <i class="bi bi-arrow-left"></i> Cek Tim Lain
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline">
                            <i class="bi bi-house"></i> Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection