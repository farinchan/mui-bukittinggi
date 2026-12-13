<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;

class Event extends Model
{

    use HasFactory, LogsActivity, ResolvesMediaUrl, HasActivityLogDescription;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Agenda')
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('Agenda', $eventName));
    }



    protected $table = 'event';
    protected $fillable = [
        'title',
        'content',
        'image',
        'file',
        'slug',
        'is_active',
        'start',
        'end',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getThumbnail()
    {
        return static::resolveMediaUrl($this->image, asset('assets-management/media/svg/files/blank-image.svg'));
    }

    public function getFile()
    {
        return static::resolveMediaUrl($this->file);
    }
}
