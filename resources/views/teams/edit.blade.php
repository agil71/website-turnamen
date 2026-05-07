@extends('layouts.main')

@section('content')
<nav aria-label="breadcrumb" class="py-4">
    <div class="container">
        <ol class="breadcrumb mb-0" style="background: transparent;">
            <li class="breadcrumb-item"><a href="{{ route('status') }}" class="text-primary text-decoration-none font-medium">Cek Status</a></li>
            <li class="breadcrumb-item text-muted">Edit Tim - {{ $team->nama_tim }}</li>
        </ol>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h4 class="font-semibold mb-1">Perbaiki Data Tim</h4>
                        <p class="text-muted" style="font-size: 0.875rem;">{{ $team->tournament->nama_turnamen }}</p>
                        <div class="alert" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 10px; font-size: 0.875rem;">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Alasan Penolakan:</strong> {{ $team->alasan_penolakan }}
                        </div>
                    </div>

                    <form method="POST" action="{{ route('teams.update', $team) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <h6 class="font-semibold mb-3">Informasi Tim</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Tim</label>
                                    <input type="text" name="nama_tim" class="form-control" value="{{ $team->nama_tim }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor WhatsApp Kapten</label>
                                    <input type="text" name="no_wa_kapten" class="form-control" value="{{ $team->no_wa_kapten }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Bukti Pembayaran (Kosongkan jika tidak ingin更换)</label>
                                <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
                                <small class="text-muted">File gambar max 2MB</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="font-semibold mb-3">Anggota Tim (4 orang)</h6>
                            
                            @php $members = $team->members; @endphp
                            
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="text-muted mb-2" style="font-size: 0.875rem;"><strong>Kapten</strong></div>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <input type="text" name="kapten_nama" class="form-control" placeholder="Nama Kapten" value="{{ $members[0]->nama_pemain }}" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input type="text" name="kapten_id" class="form-control" placeholder="ID Free Fire" value="{{ $members[0]->id_free_fire }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="border rounded-3 p-3 mb-3">
                                <div class="text-muted mb-2" style="font-size: 0.875rem;"><strong>Anggota 1</strong></div>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <input type="text" name="anggota1_nama" class="form-control" placeholder="Nama Anggota 1" value="{{ $members[1]->nama_pemain }}" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input type="text" name="anggota1_id" class="form-control" placeholder="ID Free Fire" value="{{ $members[1]->id_free_fire }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="border rounded-3 p-3 mb-3">
                                <div class="text-muted mb-2" style="font-size: 0.875rem;"><strong>Anggota 2</strong></div>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <input type="text" name="anggota2_nama" class="form-control" placeholder="Nama Anggota 2" value="{{ $members[2]->nama_pemain }}" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input type="text" name="anggota2_id" class="form-control" placeholder="ID Free Fire" value="{{ $members[2]->id_free_fire }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="border rounded-3 p-3 mb-3">
                                <div class="text-muted mb-2" style="font-size: 0.875rem;"><strong>Anggota 3</strong></div>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <input type="text" name="anggota3_nama" class="form-control" placeholder="Nama Anggota 3" value="{{ $members[3]->nama_pemain }}" required>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <input type="text" name="anggota3_id" class="form-control" placeholder="ID Free Fire" value="{{ $members[3]->id_free_fire }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <a href="{{ route('status') }}" class="btn btn-outline">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="bi bi-check2"></i> Simpan & Ajukan Ulang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection