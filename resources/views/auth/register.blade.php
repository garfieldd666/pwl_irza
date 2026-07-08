@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow border-0" style="border-radius: 15px; width: 100%; max-width: 400px;">
        <div class="card-header text-white text-center fw-bold py-3" style="background-color: #F93318; border-radius: 15px 15px 0 0;">
            DAFTAR AKUN
        </div>
        <div class="card-body p-4">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3 text-start">
                    <label class="fw-bold small">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3 text-start">
                    <label class="fw-bold small">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                </div>
                <div class="mb-4 text-start">
                    <label class="fw-bold small">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                </div>
                <button type="submit" class="btn text-white w-100 fw-bold py-2 shadow-sm" style="background-color: #F93318; border-radius: 20px;">
                    DAFTAR
                </button>
            </form>
            <div class="text-center mt-3 small">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-danger fw-bold">Login</a>
            </div>
        </div>
    </div>
</div>
@endsection