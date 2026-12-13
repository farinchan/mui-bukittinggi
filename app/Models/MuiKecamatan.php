<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;

class MuiKecamatan extends Model
{
    use LogsActivity, HasActivityLogDescription;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('MUI Kecamatan')
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('MUI Kecamatan', $eventName));
    }
    protected $table = 'mui_kecamatan';
    protected $guarded = ['id', 'created_at', 'updated_at'];
}
