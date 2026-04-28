@csrf

<div class="mb-3">
    <label class="form-label">{{ __('admin.role_name') }}</label>
    <input type="text" name="name" value="{{ old('name', $role->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required />
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label d-block">{{ __('admin.permissions') }}</label>

    @php
        $assigned = old('permissions', isset($role) ? $role->permissions->pluck('name')->all() : []);
        $grouped = $permissions->groupBy(fn ($p) => explode('.', $p->name)[0]);
    @endphp

    <div class="row">
        @forelse ($grouped as $module => $perms)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-header py-2">
                        <strong>{{ ucfirst($module) }}</strong>
                    </div>
                    <div class="card-body py-2">
                        @foreach ($perms as $permission)
                            <div class="form-check">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm-{{ $permission->id }}"
                                       class="form-check-input" @checked(in_array($permission->name, $assigned, true)) />
                                <label class="form-check-label" for="perm-{{ $permission->id }}">{{ $permission->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <p class="text-secondary">{{ __('admin.no_permissions_found') }}</p>
        @endforelse
    </div>
</div>

<div>
    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> {{ isset($role) ? __('common.update') : __('common.create') }}</button>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">{{ __('common.cancel') }}</a>
</div>
