@extends('layouts.main')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body p-4 text-center">
                    <div class="d-flex align-items-center justify-content-center bg-light rounded-xl mx-auto mb-4" style="width: 64px; height: 64px;">
                        <i class="bi bi-shield-lock fs-4 text-muted"></i>
                    </div>
                    <h5 class="font-semibold mb-1">Login Admin</h5>
                    <p class="text-muted mb-4" style="font-size: 0.875rem;">Masukkan kredensial untuk akses</p>
                    
                    <form method="POST" action="{{ route('auth.login') }}">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control text-center" placeholder="Username" required autofocus>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control text-center" placeholder="Password" required>
                        </div>
                        @if($errors->any())
                        <div class="alert mb-3" style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 12px; padding: 0.875rem;">
                            <i class="bi bi-exclamation-circle-fill"></i> Username atau password salah
                        </div>
                        @endif
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </form>
                    
                    <a href="{{ route('home') }}" class="btn btn-outline w-100 mt-3">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection