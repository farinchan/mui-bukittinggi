<?php

namespace App\Models;


use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory, ResolvesMediaUrl, LogsActivity, HasActivityLogDescription;

    protected $table = 'pengumuman';
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getImage()
    {
        return static::resolveMediaUrl($this->image, asset('images/default.png'));
    }

    public function getFile()
    {
        return static::resolveMediaUrl($this->file);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Pengumuman')
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('Pengumuman', $eventName));
    }
}
