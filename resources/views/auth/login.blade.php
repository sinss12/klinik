@extends('layouts.auth')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #4CAF50, #2ecc71);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', sans-serif;
    }

    .auth-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        width: 100%;
        max-width: 750px; /* Lebar card diperbesar */
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        animation: fadeIn 0.6s ease-in-out;
        padding: 2rem 3rem; /* Padding lebih besar */
    }

    .card-header {
        background: #27ae60;
        color: white;
        font-size: 1.8rem;
        font-weight: bold;
        padding: 1rem;
        text-align: center;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px 14px;
        border: 1px solid #ccc;
        transition: all 0.3s ease-in-out;
        font-size: 1rem;
    }

    .form-control:focus {
        border-color: #27ae60;
        box-shadow: 0 0 8px rgba(39, 174, 96, 0.4);
    }

    .btn-primary {
        background: #2ecc71;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 1rem;
        font-weight: bold;
        transition: all 0.3s ease-in-out;
    }

    .btn-primary:hover {
        background: #27ae60;
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
    }

    .btn-link {
        color: #27ae60;
        text-decoration: none;
        font-weight: 500;
    }

    .btn-link:hover {
        text-decoration: underline;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .auth-card {
            max-width: 90%;
            padding: 1rem;
        }
    }
</style>

<div class="card shadow-sm auth-card">
    <div class="card-header">{{ __('Login') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                <input id="email" type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                @error('email')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input id="password" type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    name="password" required autocomplete="current-password">

                @error('password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                    {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">{{ __('Remember Me') }}</label>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <button type="submit" class="btn btn-primary w-50">{{ __('Login') }}</button>
                @if (Route::has('password.request'))
                    <a class="btn btn-link" href="{{ route('password.request') }}">{{ __('Forgot Password?') }}</a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
