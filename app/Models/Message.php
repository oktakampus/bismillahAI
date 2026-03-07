<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // Tambahkan baris ini
    protected $fillable = [
        'conversation_id',
        'role',
        'content'
    ];

    // Relasi balik ke Conversation
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }
}