@extends('layouts.public-tailwind')

@section('title', 'Lupa Sandi - SIAP SK Desa Ciasmara')

@push('styles')
    <style>
        .forgot-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f5f5;
        }

        .forgot-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }

        .forgot-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .forgot-subtitle {
            font-size: 0.875rem;
            color: #666;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.875rem;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .submit-btn {
            width: 100%;
            padding: 0.75rem;
            background-color: #3b82f6;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #2563eb;
        }

        .submit-btn:disabled {
            background-color: #93c5fd;
            cursor: not-allowed;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 1rem;
            font-size: 0.875rem;
            color: #3b82f6;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 0.75rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
        }
    </style>
@endpush

@section('content')
    <div class="forgot-container">
        <div class="forgot-card">
            <h1 class="forgot-title">Lupa Sandi</h1>
            <p class="forgot-subtitle">Masukkan email Anda untuk menerima link pemulihan sandi.</p>

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" id="forgotForm">
                @csrf
                <input type="hidden" name="submission_token" value="{{ session('forgot_password_submission_token') }}">

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-input" 
                           placeholder="nama@email.com" value="{{ old('email') }}" required autocomplete="email" autofocus>
                </div>

                <button type="submit" id="submitBtn" class="submit-btn">
                    <span id="btnText">Kirim Link Pemulihan</span>
                </button>

                <a href="{{ route('login') }}" class="back-link">← Kembali ke Masuk</a>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const forgotForm = document.getElementById('forgotForm');
        if (forgotForm) {
            forgotForm.addEventListener('submit', function () {
                const btn = document.getElementById('submitBtn');
                const text = document.getElementById('btnText');
                btn.disabled = true;
                text.textContent = 'Mengirim...';
            });
        }
    </script>
@endpush