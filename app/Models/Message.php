<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        "penerima_id",
        "pengirim_id", 
        "pesan",
        "status",
        "encrypted_key",
        "is_encrypted",
        "delivered_at",
        "read_at",
        "read"
    ];

    protected $casts = [
        'is_encrypted' => 'boolean',
        'read' => 'boolean',
        'delivered_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    public function pengirim(){
        return $this->belongsTo(User::class, "pengirim_id");
    }

    public function penerima(){
        return $this->belongsTo(User::class, "penerima_id");
    }

    /**
     * Get the status icon for the message
     * 1 star = offline/sent
     * 2 stars gray = delivered
     * 2 stars blue = read
     */
    public function getStatusIconAttribute()
    {
        return match($this->status) {
            'sent' => '★',           // 1 bintang
            'delivered' => '★★',     // 2 bintang abu-abu
            'read' => '★★',          // 2 bintang biru
            default => '★'
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'sent' => 'text-zinc-400',
            'delivered' => 'text-zinc-400',
            'read' => 'text-blue-500',
            default => 'text-zinc-400'
        };
    }
}
