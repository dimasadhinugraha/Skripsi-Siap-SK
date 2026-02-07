@extends('layouts.public-tailwind')

@section('title', 'Lupa Sandi - SIAP SK Desa Ciasmara')

@push('styles')
    <style>
        .auth-page {
            padding: 5rem 0;
            background: radial-gradient(circle at top right, rgba(59, 130, 246, 0.03), transparent),
                radial-gradient(circle at bottom left, rgba(15, 23, 42, 0.03), transparent);
            min-height: calc(100vh - 80px);
            display: flex;
            align-items: center;
        }

        .auth-card {
            border: none;
            border-radius: 2rem;
            background: white;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .auth-header {
            padding: 3rem 2.5rem 1rem;
            text-align: center;
        }

        .auth-body {
            padding: 1rem 3rem 3rem;
        }

        .auth-title {
            font-weight: 800;
            color: var(--primary);
            font-size: 2rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .form-floating>.form-control {
            border-radius: 1rem;
            border: 1px solid rgba(0, 0, 0, 0.08);
            padding: 1rem 1.25rem;
            height: calc(3.5rem + 2px);
            font-weight: 500;
        }

        .form-floating>.form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .form-floating>label {
            padding-left: 1.25rem;
            color: var(--text-muted);
        }

        .auth-btn {
            padding: 1rem;
            font-weight: 700;
            border-radius: 1rem;
            letter-spacing: 0.02em;
            transition: all 0.3s ease;
        }

        .auth-links {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .auth-links a {
            color: var(--accent);
            font-weight: 600;
            text-decoration: none;
        }
    </style>
@endpush

@section('content')
    <section class="auth-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="auth-card">
                        <div class="auth-header">
                            <div class="mb-4">
                                <span
                                    class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle"
                                    style="width: 80px; height: 80px;">
                                    <i class="fas fa-key fa-2x"></i>
                                </span>
                            </div>
                            <h1 class="auth-title">Lupa Sandi?</h1>
                            <p class="text-muted">Jangan khawatir, kami akan mengirimkan instruksi pemulihan ke email Anda.
                            </p>
                        </div>

                        <div class="auth-body">
                            @if(session('status'))
                                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 mb-4 bg-success bg-opacity-10 text-success small"
                                    role="alert">
                                    {{ session('status') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form action="{{ route('password.email') }}" method="POST" id="forgotForm">
                                @csrf
                                <input type="hidden" name="submission_token"
                                    value="{{ session('forgot_password_submission_token') }}">

                                <div class="form-floating mb-4">
                                    <input type="email" name="email" class="form-control" id="email"
                                        placeholder="nama@email.com" value="{{ old('email') }}" required
                                        autocomplete="email" autofocus>
                                    <label for="email">Alamat Email</label>
                                </div>

                                <button type="submit" id="submitBtn" class="btn btn-minimal-primary w-100 auth-btn mb-4">
                                    <span id="btnText">Kirim Link Pemulihan</span>
                                    <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
                                </button>

                                <div class="text-center auth-links">
                                    <a href="{{ route('login') }}"><i class="fas fa-arrow-left me-2"></i>Kembali ke
                                        Masuk</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const forgotForm = document.getElementById('forgotForm');
        if (forgotForm) {
            forgotForm.addEventListener('submit', function () {
                const btn = document.getElementById('submitBtn');
                const text = document.getElementById('btnText');
                const spinner = document.getElementById('btnSpinner');

                btn.disabled = true;
                text.textContent = 'Mengirim...';
                spinner.classList.remove('d-none');
            });
        }
    </script>
@endpush