<?php

namespace App\Models;


use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryAlbum extends Model
{
    use HasFactory, ResolvesMediaUrl, LogsActivity, HasActivityLogDescription;

    protected $table = 'gallery_album';

    protected $fillable = [
        'title',
        'slug',
        'thumbnail',
        'description',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'user_id',

    ];

    public function gallery()
    {
        return $this->hasMany(Gallery::class, 'gallery_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getThumbnail()
    {
        return static::resolveMediaUrl($this->thumbnail, asset('images/default.png'));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Album Galeri')
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('Album Galeri', $eventName));
    }
}
