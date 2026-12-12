<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingWebsite extends Model
{
    use HasFactory, ResolvesMediaUrl;

    protected $table = 'setting_website';
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function getLogo()
    {
        return static::resolveMediaUrl($this->logo);
    }

    public function getFavicon()
    {
        return static::resolveMediaUrl($this->favicon, asset('images/default.png'));
    }
    
}
