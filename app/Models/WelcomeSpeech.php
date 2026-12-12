<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WelcomeSpeech extends Model
{
    use HasFactory, ResolvesMediaUrl;


    protected $table = 'welcome_speech';
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function getImage()
    {
        return static::resolveMediaUrl($this->image, asset('images/default.png'));
    }
}
