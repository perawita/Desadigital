<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $table = 'chat_messages';
    protected $primaryKey = 'id_chat_message';

    protected $fillable = [
        'id_chat_session',
        'sender_type',
        'sender_name',
        'message',
        'is_read_by_operator',
    ];

    protected $casts = [
        'is_read_by_operator' => 'boolean',
    ];

    public function session()
    {
        return $this->belongsTo(ChatSession::class, 'id_chat_session', 'id_chat_session');
    }
}
