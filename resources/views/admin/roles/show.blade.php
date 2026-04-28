@extends('layouts.admin')

@section('title', __('admin.role_details'))
@section('page_title', $role->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">{{ __('admin.roles') }}</a></li>
    <li class="breadcrumb-item active">{{ $role->name }}</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex">
            <h3 class="card-title mb-0">{{ __('admin.role') }}: {{ $role->name }}</h3>
            @can('roles.edit')
                <a href="{{ route('admin.roles.edit', $role) }}" class="ms-auto btn btn-sm btn-primary">
                    <i class="bi bi-pencil me-1"></i> {{ __('common.edit') }}
                </a>
            @endcan
        </div>
        <div class="card-body">
            <h5>{{ __('admin.permissions') }}</h5>
            @forelse ($role->permissions as $permission)
                <span class="badge text-bg-secondary me-1 mb-1">{{ $permission->name }}</span>
            @empty
                <p class="text-secondary">{{ __('admin.no_permissions_assigned') }}</p>
            @endforelse
        </div>
    </div>
@endsection
