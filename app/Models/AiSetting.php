<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AiSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'system_persona',
        'max_tokens',
        'temperature',
        'context_messages',
        'is_active',
    ];

    protected $casts = [
        'max_tokens' => 'integer',
        'temperature' => 'float',
        'context_messages' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Helper: Ambil pengaturan aktif (dengan caching)
     */
    public static function getActive()
    {
        return Cache::remember('ai_settings_active', 3600, function () {
            return self::where('is_active', true)->first() ?? self::first();
        });
    }

    /**
     * Helper: Clear cache setelah update
     */
    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('ai_settings_active');
        });
    }

    /**
     * Accessor: Format persona untuk display
     */
    public function getPersonaPreviewAttribute()
    {
        return substr($this->system_persona, 0, 100) . '...';
    }

    /**
     * Helper: Validasi temperature range
     */
    public function setTemperatureAttribute($value)
    {
        $this->attributes['temperature'] = max(0, min(1, $value));
    }

    /**
     * Helper: Validasi max tokens
     */
    public function setMaxTokensAttribute($value)
    {
        $this->attributes['max_tokens'] = max(100, min(2048, $value));
    }
}
