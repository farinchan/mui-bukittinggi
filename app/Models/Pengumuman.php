<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory, ResolvesMediaUrl;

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
}
