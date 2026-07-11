@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-4">
        <div class="card shadow border-0 rounded-3">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold m-0 text-primary">Login Absolut</h3>
                    <small class="text-muted">Manajemen Tabungan Finansial Pribadi</small>
                </div>
                
                @if($errors->any())
                    <div class="alert alert-danger py-2 small border-0">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" name="email" class="form-control py-2" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Kata Sandi (Password)</label>
                        <input type="password" name="password" class="form-control py-2" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">Masuk Sekarang</button>
                </form>
                
                <div class="mt-4 p-2 bg-light rounded border text-center">
                    <span class="text-muted small d-block">Akun Demo Default:</span>
                    <code class="small text-dark">zulfan@example.com</code> <span class="text-muted">/</span> <code class="small text-dark">password123</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection