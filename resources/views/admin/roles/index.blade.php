@extends('layouts.admin')

@section('title', __('admin.roles'))
@section('page_title', __('admin.roles'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item active">{{ __('admin.roles') }}</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-header d-flex">
            <h3 class="card-title mb-0">{{ __('admin.role_list') }}</h3>
            @can('roles.create')
                <a href="{{ route('admin.roles.create') }}" class="ms-auto btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> {{ __('admin.new_role') }}
                </a>
            @endcan
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:60px;">{{ __('common.id') }}</th>
                        <th>{{ __('common.name') }}</th>
                        <th>{{ __('admin.permissions') }}</th>
                        @canany(['roles.view', 'roles.edit', 'roles.delete'])
                            <th style="width:200px;">{{ __('common.actions') }}</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td>
                                @forelse ($role->permissions as $permission)
                                    <span class="badge text-bg-secondary">{{ $permission->name }}</span>
                                @empty
                                    <span class="text-secondary">—</span>
                                @endforelse
                            </td>
                            @canany(['roles.view', 'roles.edit', 'roles.delete'])
                                <td>
                                    @can('roles.view')
                                        <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-sm btn-outline-info" aria-label="{{ __('common.view') }}"><i class="bi bi-eye"></i></a>
                                    @endcan
                                    @can('roles.edit')
                                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary" aria-label="{{ __('common.edit') }}"><i class="bi bi-pencil"></i></a>
                                    @endcan
                                    @can('roles.delete')
                                        <form action="{{ route('admin.roles.destroy', $role) }}" method="post" class="d-inline" onsubmit="return confirm('{{ __('admin.confirm_delete_role') }}');">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-sm btn-outline-danger" aria-label="{{ __('common.delete') }}"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endcan
                                </td>
                            @endcanany
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">{{ __('admin.no_roles_found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">{{ $roles->links() }}</div>
    </div>
@endsection
