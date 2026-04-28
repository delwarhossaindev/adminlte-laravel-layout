@extends('layouts.admin')

@section('title', __('admin.edit_role'))
@section('page_title', __('admin.edit_role'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">{{ __('admin.roles') }}</a></li>
    <li class="breadcrumb-item active">{{ __('common.edit') }}</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">{{ __('admin.edit_role') }}: {{ $role->name }}</h3></div>
        <div class="card-body">
            <form action="{{ route('admin.roles.update', $role) }}" method="post">
                @method('put')
                @include('admin.roles._form')
            </form>
        </div>
    </div>
@endsection
