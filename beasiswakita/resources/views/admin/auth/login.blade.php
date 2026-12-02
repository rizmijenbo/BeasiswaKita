@extends('layouts.app')

@section('title', 'Masuk Admin')
@section('meta_description', 'Halaman masuk pengelola BeasiswaKita.')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="bk-panel shadow-sm p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <span class="bk-icon-box d-inline-grid mb-3"><i class="bi bi-shield-lock"></i></span>
                        <h1 class="h4 fw-bold mb-1">Masuk Admin</h1>
                        <p class="text-muted small mb-0">Kelola data beasiswa BeasiswaKita.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Alamat email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="admin@beasiswakita.test" maxlength="255" required autofocus autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold">Kata sandi</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required autocomplete="current-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1"
                                   @checked(old('remember'))>
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </button>
                    </form>

                    <p class="text-center small text-muted mt-4 mb-0">
                        <a href="{{ route('home') }}" class="text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke beranda
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
