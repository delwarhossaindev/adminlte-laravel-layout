@csrf

<div class="mb-3">
    <label class="form-label">{{ __('common.name') }}</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required />
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('common.email') }}</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" required />
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">{{ __('common.password') }} {{ isset($user) ? __('admin.leave_blank_to_keep') : '' }}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ isset($user) ? '' : 'required' }} />
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">{{ __('common.confirm_password') }}</label>
        <input type="password" name="password_confirmation" class="form-control" {{ isset($user) ? '' : 'required' }} />
    </div>
</div>

<div class="mb-3">
    <label class="form-label d-block">{{ __('admin.roles') }}</label>
    @php $assigned = old('roles', isset($user) ? $user->roles->pluck('name')->all() : []); @endphp
    @forelse ($roles as $role)
        <div class="form-check form-check-inline">
            <input type="checkbox" name="roles[]" value="{{ $role->name }}" id="role-{{ $role->id }}"
                   class="form-check-input" @checked(in_array($role->name, $assigned, true)) />
            <label class="form-check-label" for="role-{{ $role->id }}">{{ $role->name }}</label>
        </div>
    @empty
        <span class="text-secondary">{{ __('admin.no_roles_found') }}</span>
    @endforelse
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> {{ isset($user) ? __('common.update') : __('common.create') }}</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">{{ __('common.cancel') }}</a>
</div>
