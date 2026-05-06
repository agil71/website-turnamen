@extends('layouts.main')

@section('content')
<div class="container py-5">
    @if(session('success'))
    <div class="row justify-content-center mb-4">
        <div class="col-md-5">
            <div class="alert d-flex align-items-center gap-2" style="background: #dcfce7; border: 1px solid #86efac; color: #166534; border-radius: 12px;">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
        </div>
    </div>
    @endif
    
    @if(session('error'))
    <div class="row justify-content-center mb-4">
        <div class="col-md-5">
            <div class="alert d-flex align-items-center gap-2" style="background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; border-radius: 12px;">
                <i class="bi bi-exclamation-circle-fill fs-5"></i>
                <div>{{ session('error') }}</div>
            </div>
        </div>
    </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body p-4 text-center">
                    <div class="d-flex align-items-center justify-content-center bg-light rounded-xl mx-auto mb-4" style="width: 64px; height: 64px;">
                        <i class="bi bi-search fs-4 text-muted"></i>
                    </div>
                    <h5 class="font-semibold mb-1">Cek Status Pendaftaran</h5>
                    <p class="text-muted mb-4" style="font-size: 0.875rem;">Masukkan data tim untuk melihat status</p>
                    
                    <form method="POST" action="{{ route('status.check') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-start d-block">Nama Tim</label>
                            <input type="text" name="nama_tim" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-start d-block">Nomor WhatsApp Kapten</label>
                            <input type="text" name="no_wa_kapten" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cek Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection