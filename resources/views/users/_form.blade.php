@csrf
<div class="row">
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $user?->name) }}" placeholder="الاسم" required>
            <label>الاسم</label>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $user?->email) }}" placeholder="البريد الإلكتروني" required>
            <label>البريد الإلكتروني</label>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="كلمة المرور" @required(! $user)>
            <label>كلمة المرور {{ $user ? '(اتركها فارغة بدون تغيير)' : '' }}</label>
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-check form-switch mt-3">
            <input class="form-check-input" type="checkbox" name="is_super_admin" value="1"
                id="is-super-admin" @checked(old('is_super_admin', $user?->is_super_admin))>
            <label class="form-check-label" for="is-super-admin">سوبر يوزر - كل الصلاحيات</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                <option value="">بدون فرع (للطبيب أو السوبر يوزر فقط)</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected((int) old('branch_id', $user?->branch_id) === $branch->id)>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
            <label>الفرع</label>
            @error('branch_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <select name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror">
                <option value="">اختر سجل الطبيب عند منح دور طبيب</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" @selected((int) old('doctor_id', $user?->doctor_id) === $doctor->id)>{{ $doctor->name }} - {{ $doctor->branch->name }}</option>
                @endforeach
            </select>
            <label>سجل الطبيب</label>
            @error('doctor_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

@php
    $selectedRoles = collect(old('roles', $user?->roles?->pluck('id')->all() ?? []))->map(fn ($id) => (int) $id);
@endphp

<h6 class="mt-2 mb-3">الأدوار</h6>
<div class="row">
    @foreach ($roles as $role)
        <div class="col-md-4">
            <div class="form-check border rounded p-3 mb-3">
                <input class="form-check-input ms-0 me-2" type="checkbox" name="roles[]" value="{{ $role->id }}"
                    id="role-{{ $role->id }}" @checked($selectedRoles->contains($role->id))>
                <label class="form-check-label" for="role-{{ $role->id }}">
                    <strong>{{ $role->display_name }}</strong>
                    <span class="d-block text-muted small">{{ $role->description }}</span>
                </label>
            </div>
        </div>
    @endforeach
</div>

<button class="btn btn-primary"><i class="ri-save-line"></i> حفظ البيانات</button>
<a href="{{ route('users.index') }}" class="btn btn-light">رجوع</a>
