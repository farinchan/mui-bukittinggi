<?php

namespace App\Models;


use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingBanner extends Model
{
    use HasFactory, ResolvesMediaUrl, LogsActivity, HasActivityLogDescription;

    protected $table = 'setting_banner';
    protected $fillable = ['title', 'subtitle', 'image', 'url', 'status'];

    public function getImage()
    {
        return static::resolveMediaUrl($this->image, asset('images/default.png'));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Banner')
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('Banner', $eventName));
    }
}
