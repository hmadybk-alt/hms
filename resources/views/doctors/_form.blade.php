@csrf
<div class="row">
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <select name="branch_id" class="form-control @error('branch_id') is-invalid @enderror" data-doctor-branch required>
                <option value="">اختر الفرع</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(old('branch_id', $doctor?->branch_id) == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
            <label>الفرع</label>
            @error('branch_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <select name="section_id" class="form-control @error('section_id') is-invalid @enderror"
                data-doctor-section data-selected-section="{{ old('section_id', $doctor?->section_id) }}" required>
                <option value="">اختر القسم</option>
                @foreach ($sections as $section)
                    <option value="{{ $section->id }}" data-branch-id="{{ $section->branch_id }}"
                        @selected(old('section_id', $doctor?->section_id) == $section->id)>
                        {{ $section->name }} — {{ $section->branch->name }}
                    </option>
                @endforeach
            </select>
            <label>القسم</label>
            @error('section_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6"><div class="form-floating mb-3"><input name="name" class="form-control" value="{{ old('name', $doctor?->name) }}" placeholder="اسم الطبيب" required><label>اسم الطبيب</label></div></div>
    <div class="col-md-3"><div class="form-floating mb-3"><input name="code" class="form-control" value="{{ old('code', $doctor?->code) }}" placeholder="الكود" required><label>كود الطبيب</label></div></div>
    <div class="col-md-3"><div class="form-floating mb-3"><input name="specialty" class="form-control" value="{{ old('specialty', $doctor?->specialty) }}" placeholder="التخصص" required><label>التخصص</label></div></div>
    <div class="col-md-4"><div class="form-floating mb-3"><input name="phone" class="form-control" value="{{ old('phone', $doctor?->phone) }}" placeholder="الهاتف"><label>الهاتف</label></div></div>
    <div class="col-md-4"><div class="form-floating mb-3"><input type="email" name="email" class="form-control" value="{{ old('email', $doctor?->email) }}" placeholder="البريد"><label>البريد الإلكتروني</label></div></div>
    <div class="col-md-2">
        <div class="form-floating mb-3">
            <select name="gender" class="form-control">
                <option value="">الجنس</option>
                @foreach (['male', 'female'] as $gender)
                    <option value="{{ $gender }}" @selected(old('gender', $doctor?->gender) === $gender)>{{ __('clinic.genders.' . $gender) }}</option>
                @endforeach
            </select>
            <label>الجنس</label>
        </div>
    </div>
    <div class="col-md-2"><div class="form-floating mb-3"><input type="number" step="0.01" name="consultation_fee" class="form-control" value="{{ old('consultation_fee', $doctor?->consultation_fee ?? 0) }}" placeholder="الكشف" required><label>قيمة الكشف</label></div></div>
    <div class="col-md-3">
        <div class="form-floating mb-3">
            <select name="status" class="form-control" required>
                @foreach (['active', 'inactive'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $doctor?->status ?? 'active') === $status)>{{ __('clinic.statuses.' . $status) }}</option>
                @endforeach
            </select>
            <label>الحالة</label>
        </div>
    </div>
    <div class="col-md-9">
        <div class="form-floating mb-3">
            <textarea name="bio" class="form-control" placeholder="نبذة" style="height: 90px">{{ old('bio', $doctor?->bio) }}</textarea>
            <label>نبذة مهنية</label>
        </div>
    </div>
</div>
<button class="btn btn-primary"><i class="ri-save-line"></i> حفظ البيانات</button>
<a href="{{ route('doctors.index') }}" class="btn btn-light">رجوع</a>
