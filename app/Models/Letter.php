<?php

namespace App\Models;


use Spatie\Activitylog\LogOptions;
use App\Traits\HasActivityLogDescription;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    use HasFactory, LogsActivity, HasActivityLogDescription;

    protected $table = 'letter';

    protected $fillable = [
        'nomor_surat',
        'perihal',
        'lampiran',
        'pengirim',
        'penerima',
        'tanggal_surat',
        'tipe_surat',
        'file',
        'keterangan',
    ];

    public function getTipeSurat()
    {
        return $this->tipe_surat == 'masuk' ? 'Surat Masuk' : 'Surat Keluar';
    }

    public function getTanggalSurat()
    {
        return date('d F Y', strtotime($this->tanggal_surat));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Surat Menyurat')
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->buildActivityDescription('Surat Menyurat', $eventName));
    }
}
