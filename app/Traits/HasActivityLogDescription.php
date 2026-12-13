<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasActivityLogDescription
{
    protected function buildActivityDescription(string $logName, string $eventName): string
    {
        $label = $this->resolveActivitySubjectLabel();
        $subject = $label !== null ? "\"{$label}\"" : '';
        $idPart = $this->getKey() ? '#' . $this->getKey() : '';
        $target = trim($subject . ($idPart !== '' ? " ({$idPart})" : ''));
        $prefix = $target !== '' ? "{$logName} {$target}" : $logName;

        return match ($eventName) {
            'created' => "{$prefix} telah dibuat",
            'updated' => "{$prefix} telah diperbarui",
            'deleted' => "{$prefix} telah dihapus",
            default => "{$prefix} ({$eventName})",
        };
    }

    protected function resolveActivitySubjectLabel(): ?string
    {
        $candidates = ['title', 'name', 'perihal', 'nomor_surat', 'subject', 'email', 'type', 'ip'];

        foreach ($candidates as $attribute) {
            $value = $this->getAttribute($attribute);
            if (is_string($value) && trim($value) !== '') {
                return Str::limit(trim($value), 60);
            }
        }

        return null;
    }
}
