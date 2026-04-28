@extends('layouts.admin')

@section('title', __('admin.edit_permission'))
@section('page_title', __('admin.edit_permission'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.permissions.index') }}">{{ __('admin.permissions') }}</a></li>
    <li class="breadcrumb-item active">{{ __('common.edit') }}</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">{{ __('admin.edit_permission') }}: {{ $permission->name }}</h3></div>
        <div class="card-body">
            <form action="{{ route('admin.permissions.update', $permission) }}" method="post">
                @csrf
                @method('put')
                <div class="mb-3">
                    <label class="form-label">{{ __('admin.permission_name') }}</label>
                    <input type="text" name="name" value="{{ old('name', $permission->name) }}" class="form-control @error('name') is-invalid @enderror" required />
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> {{ __('common.update') }}</button>
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">{{ __('common.cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
