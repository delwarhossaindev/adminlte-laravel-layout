@extends('layouts.admin')

@section('title', config('app.name', 'AdminLTE 4'))
@section('page_title', __('admin.dashboard'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('admin.dashboard') }}</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    @canany(['users.view', 'roles.view', 'permissions.view'])
        <div class="row">
            @can('users.view')
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3>{{ $stats['users'] ?? 0 }}</h3>
                            <p>{{ __('admin.total_users') }}</p>
                        </div>
                        <i class="small-box-icon bi bi-people-fill" style="font-size: 70px; opacity: .3;"></i>
                        <a href="{{ route('admin.users.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            {{ __('admin.manage') }} <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endcan

            @can('roles.view')
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3>{{ $stats['roles'] ?? 0 }}</h3>
                            <p>{{ __('admin.roles') }}</p>
                        </div>
                        <i class="small-box-icon bi bi-shield-lock-fill" style="font-size: 70px; opacity: .3;"></i>
                        <a href="{{ route('admin.roles.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            {{ __('admin.manage') }} <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endcan

            @can('permissions.view')
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <h3>{{ $stats['permissions'] ?? 0 }}</h3>
                            <p>{{ __('admin.permissions') }}</p>
                        </div>
                        <i class="small-box-icon bi bi-key-fill" style="font-size: 70px; opacity: .3;"></i>
                        <a href="{{ route('admin.permissions.index') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                            {{ __('admin.manage') }} <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endcan
        </div>
    @endcanany

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('admin.welcome', ['name' => auth()->user()->name]) }}</h3>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        {{ __('admin.your_roles') }}
                        @forelse (auth()->user()->roles as $role)
                            <span class="badge text-bg-info">{{ $role->name }}</span>
                        @empty
                            <span class="text-secondary">{{ __('admin.no_roles') }}</span>
                        @endforelse
                    </p>
                    <p class="mb-0 text-secondary">{{ __('admin.use_sidebar_hint') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
