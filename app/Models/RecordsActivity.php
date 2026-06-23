<?php

namespace App\Models;

use LogicException;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

trait RecordsActivity
{
    use LogsActivity;

    public static function bootRecordsActivity(): void
    {
        static::deleting(function (): never {
            throw new LogicException('الحذف غير مسموح في هذا النظام. استخدم تغيير الحالة أو التعطيل.');
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->dontLogIfAttributesChangedOnly(['updated_at'])
            ->logExcept(['password', 'remember_token']);
    }
}
