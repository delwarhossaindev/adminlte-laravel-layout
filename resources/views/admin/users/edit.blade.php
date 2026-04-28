@extends('layouts.admin')

@section('title', __('admin.edit_user'))
@section('page_title', __('admin.edit_user'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">{{ __('admin.users') }}</a></li>
    <li class="breadcrumb-item active">{{ __('common.edit') }}</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">{{ __('admin.edit_user') }}: {{ $user->name }}</h3></div>
        <div class="card-body">
            <form action="{{ route('admin.users.update', $user) }}" method="post">
                @method('put')
                @include('admin.users._form')
            </form>
        </div>
    </div>
@endsection
