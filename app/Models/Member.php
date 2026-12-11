<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'section_id',
        'name',
        'uid',
        'chest_number',
        'qr_code',
        'qr_generated_at',
        'class_year',
    ];

    protected $casts = [
        'qr_generated_at' => 'datetime',
    ];

    public function hasQr(): bool
    {
        return !empty($this->qr_code);
    }

    public function getQrPayloadAttribute(): ?string
    {
        if (!$this->qr_code) {
            return null;
        }

        return route('public.qr.verify', $this->qr_code);
    }

    public static function generateUniqueQrCode(int $memberId): string
    {
        $prefix = 'MASA26-' . str_pad((string) $memberId, 4, '0', STR_PAD_LEFT) . '-';

        do {
            $candidate = $prefix . strtoupper(Str::random(6));
        } while (static::where('qr_code', $candidate)->exists());

        return $candidate;
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function registrations()
    {
        return $this->hasMany(ProgramRegistration::class);
    }
}
