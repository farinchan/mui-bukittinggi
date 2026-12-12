<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingBanner extends Model
{
    use HasFactory, ResolvesMediaUrl;

    protected $table = 'setting_banner';
    protected $fillable = ['title', 'subtitle', 'image', 'url', 'status'];

    public function getImage()
    {
        return static::resolveMediaUrl($this->image, asset('images/default.png'));
    }

}
