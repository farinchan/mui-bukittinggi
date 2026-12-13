<?php

namespace App\Models;


use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, ResolvesMediaUrl, LogsActivity, HasActivityLogDescription;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'keanggotaan',
        'pekerjaan',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
        ];
    }

    public function getPhoto()
    {
        return static::resolveMediaUrl($this->photo, 'https://ui-avatars.com/api/?background=015C45&color=fff&name=' . urlencode($this->name));
    }

    public function formatListAttribute(?string $value): string
    {
        if (empty($value)) {
            return '-';
        }

        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return count($decoded) > 0 ? implode(', ', $decoded) : '-';
        }

        return $value;
    }

    public function kajian()
    {
        return $this->hasMany(Kajian::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Pengguna')
            ->logAll()
            ->logExcept(['password', 'remember_token', 'created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('Pengguna', $eventName));
    }
}
