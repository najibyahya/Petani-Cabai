<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'last_activity_at',
    ];

    protected $casts = [
        'last_activity_at' => 'datetime',
    ];

    /**
     * Relasi: Conversation belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Conversation memiliki banyak messages
     */
    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
    }

    /**
     * Helper: Generate judul otomatis dari pesan pertama
     */
    public function generateTitle()
    {
        $firstMessage = $this->messages()->where('role', 'user')->first();
        
        if ($firstMessage) {
            $title = substr($firstMessage->content, 0, 50);
            if (strlen($firstMessage->content) > 50) {
                $title .= '...';
            }
            $this->update(['title' => $title]);
        }
    }

    /**
     * Helper: Update waktu aktivitas terakhir
     */
    public function touchActivity()
    {
        $this->update(['last_activity_at' => now()]);
    }

    /**
     * Helper: Ambil N pesan terakhir untuk konteks
     */
    public function getContextMessages(int $limit = 10)
    {
        return $this->messages()
            ->whereIn('role', ['user', 'assistant'])
            ->latest()
            ->take($limit)
            ->get()
            ->reverse()
            ->values();
    }

    /**
     * Scope: Urutkan berdasarkan aktivitas terbaru
     */
    public function scopeLatestActivity($query)
    {
        return $query->orderBy('last_activity_at', 'desc');
    }

    /**
     * Accessor: Format waktu relatif
     */
    public function getLastActivityHumanAttribute()
    {
        return $this->last_activity_at ? 
            $this->last_activity_at->diffForHumans() : 
            'Tidak ada aktivitas';
    }
}
