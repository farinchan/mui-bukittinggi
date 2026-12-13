<?php

namespace App\Models;


use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory, ResolvesMediaUrl, LogsActivity, HasActivityLogDescription;

    protected $table = 'gallery';

    protected $fillable = [
        'type',
        'video',
        'foto',
        'gallery_album_id',
        'user_id',
    ];

    public function album()
    {
        return $this->belongsTo(GalleryAlbum::class, 'gallery_album_id');
    }

    public function getFoto()
    {
        return static::resolveMediaUrl($this->foto, asset('images/default.png'));
    }

    public function getVideo()
    {
        return str_replace('watch?v=', 'embed/', $this->video);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getUrl()
    {
        if (empty($this->foto)) {
            return asset('images/default.png');
        }

        if (preg_match('#^https?://#i', $this->foto) === 1) {
            return $this->foto;
        }

        return url('/') . Storage::url($this->foto);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Galeri')
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('Galeri', $eventName));
    }
}
