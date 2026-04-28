@extends('layouts.guest')

@section('title', __('auth.sign_up'))

@section('content')
    <p class="login-box-msg">{{ __('auth.register_msg') }}</p>

    <form action="{{ route('register') }}" method="post">
        @csrf

        <div class="input-group mb-3">
            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="{{ __('auth.full_name') }}" autofocus required />
            <div class="input-group-text"><span class="bi bi-person"></span></div>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="{{ __('common.email') }}" required />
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

        <div class="input-group mb-3">
            <input type="password" name="password_confirmation" class="form-control" placeholder="{{ __('auth.retype_password') }}" required />
            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
        </div>

        <div class="row">
            <div class="col-8">
                <p class="mb-0">
                    <a href="{{ route('login') }}">{{ __('auth.have_account_link') }}</a>
                </p>
            </div>
            <div class="col-4">
                <button type="submit" class="btn btn-primary w-100">{{ __('auth.register') }}</button>
            </div>
        </div>
    </form>
@endsection
