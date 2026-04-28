@extends('layouts.admin')

@section('title', __('admin.user_details'))
@section('page_title', $user->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">{{ __('admin.users') }}</a></li>
    <li class="breadcrumb-item active">{{ $user->name }}</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header d-flex">
            <h3 class="card-title mb-0">{{ __('admin.user_details') }}</h3>
            @can('users.edit')
                <a href="{{ route('admin.users.edit', $user) }}" class="ms-auto btn btn-sm btn-primary">
                    <i class="bi bi-pencil me-1"></i> {{ __('common.edit') }}
                </a>
            @endcan
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">{{ __('common.id') }}</dt>
                <dd class="col-sm-9">{{ $user->id }}</dd>

                <dt class="col-sm-3">{{ __('common.name') }}</dt>
                <dd class="col-sm-9">{{ $user->name }}</dd>

                <dt class="col-sm-3">{{ __('common.email') }}</dt>
                <dd class="col-sm-9">{{ $user->email }}</dd>

                <dt class="col-sm-3">{{ __('admin.roles') }}</dt>
                <dd class="col-sm-9">
                    @forelse ($user->roles as $role)
                        <span class="badge text-bg-info">{{ $role->name }}</span>
                    @empty
                        <span class="text-secondary">{{ __('admin.no_roles') }}</span>
                    @endforelse
                </dd>

                <dt class="col-sm-3">{{ __('admin.direct_permissions') }}</dt>
                <dd class="col-sm-9">
                    @forelse ($user->permissions as $permission)
                        <span class="badge text-bg-secondary">{{ $permission->name }}</span>
                    @empty
                        <span class="text-secondary">{{ __('admin.no_permissions_assigned') }}</span>
                    @endforelse
                </dd>

                <dt class="col-sm-3">{{ __('common.created_at') }}</dt>
                <dd class="col-sm-9">{{ $user->created_at?->format('Y-m-d H:i') }}</dd>
            </dl>
        </div>
    </div>
@endsection
