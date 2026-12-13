<?php

namespace App\Models;


use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory, ResolvesMediaUrl, LogsActivity, HasActivityLogDescription;

    protected $table = 'news';
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'validated_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function comments()
    {
        return $this->hasMany(NewsComment::class, 'news_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function viewers()
    {
        return $this->hasMany(NewsViewer::class, 'news_id');
    }

    public function getThumbnail()
    {
        return static::resolveMediaUrl($this->thumbnail, asset('images/default.png'));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Berita')
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('Berita', $eventName));
    }
}
