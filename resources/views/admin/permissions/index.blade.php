@extends('layouts.admin')

@section('title', __('admin.permissions'))
@section('page_title', __('admin.permissions'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item active">{{ __('admin.permissions') }}</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-header d-flex">
            <h3 class="card-title mb-0">{{ __('admin.permission_list') }}</h3>
            @can('permissions.create')
                <a href="{{ route('admin.permissions.create') }}" class="ms-auto btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> {{ __('admin.new_permission') }}
                </a>
            @endcan
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:60px;">{{ __('common.id') }}</th>
                        <th>{{ __('common.name') }}</th>
                        <th>{{ __('common.created_at') }}</th>
                        @canany(['permissions.edit', 'permissions.delete'])
                            <th style="width:160px;">{{ __('common.actions') }}</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @forelse ($permissions as $permission)
                        <tr>
                            <td>{{ $permission->id }}</td>
                            <td><code>{{ $permission->name }}</code></td>
                            <td>{{ $permission->created_at?->format('Y-m-d') }}</td>
                            @canany(['permissions.edit', 'permissions.delete'])
                                <td>
                                    @can('permissions.edit')
                                        <a href="{{ route('admin.permissions.edit', $permission) }}" class="btn btn-sm btn-outline-primary" aria-label="{{ __('common.edit') }}"><i class="bi bi-pencil"></i></a>
                                    @endcan
                                    @can('permissions.delete')
                                        <form action="{{ route('admin.permissions.destroy', $permission) }}" method="post" class="d-inline" onsubmit="return confirm('{{ __('admin.confirm_delete_permission') }}');">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-sm btn-outline-danger" aria-label="{{ __('common.delete') }}"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endcan
                                </td>
                            @endcanany
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">{{ __('admin.no_permissions_found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">{{ $permissions->links() }}</div>
    </div>
@endsection
