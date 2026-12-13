<?php

namespace App\Models;


use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kajian extends Model
{
    use HasFactory, ResolvesMediaUrl, LogsActivity, HasActivityLogDescription;

    protected $table = 'kajian';
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'validated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function kajianViewer()
    {
        return $this->hasMany(KajianViewer::class, 'kajian_id');
    }

    public function kajianComment()
    {
        return $this->hasMany(KajianComment::class, 'kajian_id');
    }

    public function getThumbnail()
    {
        return static::resolveMediaUrl($this->thumbnail, asset('images/default.png'));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Kajian')
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('Kajian', $eventName));
    }
}
