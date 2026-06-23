@csrf
<div class="row">
    <div class="col-md-4">
        <div class="form-floating mb-3">
            <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required>
                <option value="">اختر الفرع</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected((int) old('branch_id', $patient?->branch_id) === $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select><label>الفرع</label>
            @error('branch_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating mb-3">
            <input type="text" name="medical_number" class="form-control @error('medical_number') is-invalid @enderror"
                value="{{ old('medical_number', $patient?->medical_number) }}" placeholder="رقم الملف" required>
            <label>رقم الملف</label>
            @error('medical_number')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-floating mb-3">
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $patient?->name) }}" placeholder="اسم المريض" required>
            <label>اسم المريض</label>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating mb-3">
            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $patient?->phone) }}" placeholder="الهاتف" required>
            <label>الهاتف</label>
            @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $patient?->email) }}" placeholder="البريد الإلكتروني">
            <label>البريد الإلكتروني</label>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating mb-3">
            <select name="gender" class="form-control @error('gender') is-invalid @enderror" required>
                <option value="">اختر الجنس</option>
                @foreach (['male', 'female'] as $gender)
                    <option value="{{ $gender }}" @selected(old('gender', $patient?->gender) === $gender)>{{ __('clinic.genders.' . $gender) }}</option>
                @endforeach
            </select>
            <label>الجنس</label>
            @error('gender')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-floating mb-3">
            <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror"
                value="{{ old('birth_date', $patient?->birth_date?->format('Y-m-d')) }}" placeholder="تاريخ الميلاد">
            <label>تاريخ الميلاد</label>
            @error('birth_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-floating mb-3">
            <input type="text" name="blood_type" class="form-control @error('blood_type') is-invalid @enderror"
                value="{{ old('blood_type', $patient?->blood_type) }}" placeholder="فصيلة الدم">
            <label>فصيلة الدم</label>
            @error('blood_type')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-floating mb-3">
            <input type="text" name="national_id" class="form-control @error('national_id') is-invalid @enderror"
                value="{{ old('national_id', $patient?->national_id) }}" placeholder="الرقم الوطني">
            <label>الرقم الوطني</label>
            @error('national_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-floating mb-3">
            <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                @foreach (['active', 'inactive'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $patient?->status ?? 'active') === $status)>{{ __('clinic.statuses.' . $status) }}</option>
                @endforeach
            </select>
            <label>الحالة</label>
            @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <input type="text" name="emergency_contact_name" class="form-control"
                value="{{ old('emergency_contact_name', $patient?->emergency_contact_name) }}" placeholder="اسم جهة الطوارئ">
            <label>اسم جهة الطوارئ</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <input type="tel" name="emergency_contact_phone" class="form-control"
                value="{{ old('emergency_contact_phone', $patient?->emergency_contact_phone) }}" placeholder="هاتف الطوارئ">
            <label>هاتف الطوارئ</label>
        </div>
    </div>
    <div class="col-12">
        <div class="form-floating mb-3">
            <input type="text" name="address" class="form-control" value="{{ old('address', $patient?->address) }}" placeholder="العنوان">
            <label>العنوان</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <textarea name="allergies" class="form-control" placeholder="الحساسيات" style="height: 110px">{{ old('allergies', $patient?->allergies) }}</textarea>
            <label>الحساسيات</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-floating mb-3">
            <textarea name="medical_history" class="form-control" placeholder="التاريخ المرضي" style="height: 110px">{{ old('medical_history', $patient?->medical_history) }}</textarea>
            <label>التاريخ المرضي</label>
        </div>
    </div>
</div>
<button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> حفظ البيانات</button>
<a href="{{ route('patients.index') }}" class="btn btn-light">رجوع</a>
