<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'role',
        'content',
        'tokens_used',
    ];

    protected $casts = [
        'tokens_used' => 'integer',
    ];

    /**
     * Relasi: Message belongs to Conversation
     */
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Helper: Cek apakah pesan dari user
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Helper: Cek apakah pesan dari AI
     */
    public function isAssistant(): bool
    {
        return $this->role === 'assistant';
    }

    /**
     * Helper: Estimasi token (sekitar 1 token = 4 karakter)
     */
    public function estimateTokens(): int
    {
        return (int) ceil(strlen($this->content) / 4);
    }

    /**
     * Scope: Ambil hanya pesan user
     */
    public function scopeUserMessages($query)
    {
        return $query->where('role', 'user');
    }

    /**
     * Scope: Ambil hanya pesan assistant
     */
    public function scopeAssistantMessages($query)
    {
        return $query->where('role', 'assistant');
    }

    /**
     * Accessor: Format waktu
     */
    public function getFormattedTimeAttribute()
    {
        return $this->created_at->format('H:i');
    }

    /**
     * Accessor: Format tanggal
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d M Y');
    }
}
