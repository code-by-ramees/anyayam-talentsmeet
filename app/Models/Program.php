<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'section_id',
        'category_id',
        'stage_type',
        'type',
        'max_groups',
        'max_members',
        'max_participants',
        'status',
        'result_qr_code',
        'result_qr_generated_at',
    ];

    protected $casts = [
        'max_groups' => 'integer',
        'max_members' => 'integer',
        'max_participants' => 'integer',
        'result_qr_generated_at' => 'datetime',
    ];

    public function hasResultQr(): bool
    {
        return !empty($this->result_qr_code);
    }

    public function getResultQrPayloadAttribute(): ?string
    {
        if (!$this->result_qr_code) {
            return null;
        }

        return route('public.result-qr.show', $this->result_qr_code);
    }

    public static function generateUniqueResultQrCode(int $programId): string
    {
        $prefix = 'RES26-' . str_pad((string) $programId, 4, '0', STR_PAD_LEFT) . '-';

        do {
            $candidate = $prefix . strtoupper(Str::random(6));
        } while (static::where('result_qr_code', $candidate)->exists());

        return $candidate;
    }

    /**
     * Ensure this program has a unique result QR code assigned.
     */
    public function ensureResultQr(bool $forceRegenerate = false): string
    {
        if (!$forceRegenerate && $this->hasResultQr()) {
            return $this->result_qr_code;
        }

        $code = static::generateUniqueResultQrCode($this->id);
        $this->update([
            'result_qr_code' => $code,
            'result_qr_generated_at' => now(),
        ]);

        return $code;
    }

    public function isStage(): bool
    {
        return $this->stage_type === 'stage';
    }

    public function getStageLabelAttribute(): string
    {
        return $this->stage_type === 'non_stage' ? 'Non-Stage' : 'Stage';
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function registrations()
    {
        return $this->hasMany(ProgramRegistration::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function publishedResults()
    {
        return $this->hasMany(Result::class)->where('is_published', true);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isResultsPublished(): bool
    {
        return $this->results()->where('is_published', true)->exists();
    }
}
