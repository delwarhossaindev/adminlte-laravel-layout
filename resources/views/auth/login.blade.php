@extends('layouts.guest')

@section('title', __('auth.sign_in'))

@section('content')
    <p class="login-box-msg">{{ __('auth.sign_in_msg') }}</p>

    <form action="{{ route('login') }}" method="post">
        @csrf

        <div class="input-group mb-3">
            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="{{ __('common.email') }}" autofocus required />
            <div class="input-group-text"><span class="bi bi-envelope"></span></div>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ __('common.password') }}" required />
            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-8">
                <div class="form-check">
                    <input type="checkbox" name="remember" value="1" class="form-check-input" id="remember" />
                    <label class="form-check-label" for="remember">{{ __('auth.remember_me') }}</label>
                </div>
            </div>
            <div class="col-4">
                <button type="submit" class="btn btn-primary w-100">{{ __('auth.sign_in') }}</button>
            </div>
        </div>
    </form>

    <p class="mb-0 mt-3 text-center">
        <a href="{{ route('register') }}" class="text-center">{{ __('auth.register_link') }}</a>
    </p>

    <div class="text-center mt-3">
        <a href="{{ route('lang.switch', 'en') }}" class="me-2 {{ app()->getLocale() === 'en' ? 'fw-bold' : '' }}">English</a>
        |
        <a href="{{ route('lang.switch', 'bn') }}" class="ms-2 {{ app()->getLocale() === 'bn' ? 'fw-bold' : '' }}">বাংলা</a>
    </div>
@endsection
