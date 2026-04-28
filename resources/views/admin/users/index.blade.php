@extends('layouts.admin')

@section('title', __('admin.users'))
@section('page_title', __('admin.users'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('common.home') }}</a></li>
    <li class="breadcrumb-item active">{{ __('admin.users') }}</li>
@endsection

@section('content')
    @include('admin.partials.flash')

    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <h3 class="card-title mb-0">{{ __('admin.user_list') }}</h3>

            <form method="get" action="{{ route('admin.users.index') }}" class="ms-auto d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="{{ __('admin.search_user_email') }}" />
                <button class="btn btn-sm btn-outline-secondary" aria-label="{{ __('common.search') }}"><i class="bi bi-search"></i></button>
            </form>

            @can('users.create')
                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> {{ __('admin.new_user') }}
                </a>
            @endcan
        </div>

        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">{{ __('common.id') }}</th>
                        <th>{{ __('common.name') }}</th>
                        <th>{{ __('common.email') }}</th>
                        <th>{{ __('admin.roles') }}</th>
                        @canany(['users.view', 'users.edit', 'users.delete'])
                            <th style="width: 220px;">{{ __('common.actions') }}</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @forelse ($user->roles as $role)
                                    <span class="badge text-bg-info">{{ $role->name }}</span>
                                @empty
                                    <span class="text-secondary">—</span>
                                @endforelse
                            </td>
                            @canany(['users.view', 'users.edit', 'users.delete'])
                                <td>
                                    @can('users.view')
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-info" aria-label="{{ __('common.view') }}"><i class="bi bi-eye"></i></a>
                                    @endcan
                                    @can('users.edit')
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" aria-label="{{ __('common.edit') }}"><i class="bi bi-pencil"></i></a>
                                    @endcan
                                    @can('users.delete')
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="post" class="d-inline" onsubmit="return confirm('{{ __('admin.confirm_delete_user') }}');">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-sm btn-outline-danger" aria-label="{{ __('common.delete') }}"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endcan
                                </td>
                            @endcanany
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">{{ __('admin.no_users') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $users->links() }}
        </div>
    </div>
@endsection
