@extends('layouts.admin')

@section('title', __('admin.new_user'))
@section('page_title', __('admin.new_user'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">{{ __('admin.users') }}</a></li>
    <li class="breadcrumb-item active">{{ __('common.create') }}</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">{{ __('admin.new_user') }}</h3></div>
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="post">
                @include('admin.users._form')
            </form>
        </div>
    </div>
@endsection
