@csrf
<div class="row">
    <div class="col-md-4">
        <div class="form-floating mb-3">
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $role?->name) }}" placeholder="role-name" required>
            <label>المعرّف</label>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-floating mb-3">
            <input type="text" name="display_name" class="form-control @error('display_name') is-invalid @enderror"
                value="{{ old('display_name', $role?->display_name) }}" placeholder="اسم الدور" required>
            <label>اسم الدور</label>
            @error('display_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-12">
        <div class="form-floating mb-3">
            <textarea name="description" class="form-control" placeholder="الوصف" style="height: 90px">{{ old('description', $role?->description) }}</textarea>
            <label>الوصف</label>
        </div>
    </div>
</div>

@php
    $selectedPermissions = collect(old('permissions', $role?->permissions?->pluck('id')->all() ?? []))->map(fn ($id) => (int) $id);
@endphp

<div class="row">
    @foreach ($permissionGroups as $group => $permissions)
        <div class="col-xl-4 col-md-6">
            <div class="border rounded p-3 mb-3">
                <div class="border-bottom pb-2 mb-3">
                    <h6 class="mb-0">{{ $group }}</h6>
                </div>
                @foreach ($permissions as $permission)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="permissions[]"
                            value="{{ $permission->id }}" id="permission-{{ $permission->id }}"
                            @checked($selectedPermissions->contains($permission->id))>
                        <label class="form-check-label" for="permission-{{ $permission->id }}">
                            {{ $permission->display_name }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

<button class="btn btn-primary"><i class="ri-save-line"></i> حفظ الدور</button>
<a href="{{ route('roles.index') }}" class="btn btn-light">رجوع</a>
