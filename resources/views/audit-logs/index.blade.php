@extends('layouts.main-body-structer')
@section('page-title') سجل العمليات @endsection
@section('content')
    <x-card title="سجل العمليات">
        <x-slot name="body">
            <div class="table-responsive"><table class="table table-hover"><thead><tr><th>التاريخ</th><th>المستخدم</th><th>الحدث</th><th>العنصر</th><th>التغييرات</th></tr></thead><tbody>
                @forelse ($activities as $activity)
                    @php
                        $oldValues = collect($activity->properties->get('old', []))->except(['updated_at', 'password', 'remember_token']);
                        $newValues = collect($activity->properties->get('attributes', []))->except(['updated_at', 'password', 'remember_token']);
                        $changedFields = $oldValues->keys()->merge($newValues->keys())->unique();
                        $eventLabel = match ($activity->event) {
                            'created' => 'إنشاء',
                            'updated' => 'تعديل',
                            default => $activity->event ?? $activity->description,
                        };
                    @endphp
                    <tr>
                        <td class="text-nowrap">{{ $activity->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $activity->causer?->name ?? 'النظام' }}</td>
                        <td><span class="badge bg-primary-transparent">{{ $eventLabel }}</span></td>
                        <td>{{ class_basename($activity->subject_type ?? '-') }} #{{ $activity->subject_id ?? '-' }}</td>
                        <td>
                            @if ($changedFields->isNotEmpty())
                                <details>
                                    <summary class="text-primary cursor-pointer">عرض {{ $changedFields->count() }} تغييرات</summary>
                                    <div class="table-responsive mt-2">
                                        <table class="table table-sm table-bordered mb-0">
                                            <thead><tr><th>الحقل</th><th>قبل التعديل</th><th>بعد التعديل</th></tr></thead>
                                            <tbody>
                                                @foreach ($changedFields as $field)
                                                    @php
                                                        $oldValue = $oldValues->get($field);
                                                        $newValue = $newValues->get($field);
                                                        $formatValue = fn ($value) => is_array($value)
                                                            ? json_encode($value, JSON_UNESCAPED_UNICODE)
                                                            : (is_bool($value) ? ($value ? 'نعم' : 'لا') : ($value ?? '—'));
                                                    @endphp
                                                    <tr>
                                                        <td><code>{{ $field }}</code></td>
                                                        <td class="text-danger">{{ $formatValue($oldValue) }}</td>
                                                        <td class="text-success">{{ $formatValue($newValue) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </details>
                            @else
                                <span class="text-muted">لا توجد قيم مسجلة</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">لا توجد عمليات مسجلة بعد.</td></tr>
                @endforelse
            </tbody></table></div>{{ $activities->links() }}
        </x-slot>
    </x-card>
@endsection
