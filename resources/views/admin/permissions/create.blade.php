@extends('layouts.admin')

@section('title', __('admin.new_permission'))
@section('page_title', __('admin.new_permission'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.permissions.index') }}">{{ __('admin.permissions') }}</a></li>
    <li class="breadcrumb-item active">{{ __('common.create') }}</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">{{ __('admin.new_permission') }}</h3></div>
        <div class="card-body">
            <form action="{{ route('admin.permissions.store') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label class="form-label">{{ __('admin.permission_hint', ['example' => 'posts.view']) }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required />
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> {{ __('common.create') }}</button>
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">{{ __('common.cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
