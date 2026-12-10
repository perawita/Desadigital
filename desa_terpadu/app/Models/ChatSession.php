<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    protected $table = 'chat_sessions';
    protected $primaryKey = 'id_chat_session';

    protected $fillable = [
        'session_token',
        'id_user',
        'visitor_name',
        'mode',
        'status',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'id_chat_session', 'id_chat_session')
            ->orderBy('id_chat_message');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
