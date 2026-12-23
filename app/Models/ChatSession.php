<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    protected $fillable = ['user_id', 'ai_persona_id', 'system_prompt',
        'temperature', 'top_p', 'num_ctx', 'max_tokens'];

    public function messages() { return $this->hasMany(ChatMessage::class); }
}
