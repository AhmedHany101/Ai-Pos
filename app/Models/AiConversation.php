<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiConversation extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'messages',
        'questions_count',
        'status',
        'ai_drink_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    protected $casts = [
        'messages' => 'array',
    ];
    public function messages()
    {
        return $this->hasMany(AiConversationMessage::class,'conversation_id');
    }
    public function drink()
    {
        return $this->belongsTo(AiAgentDrink::class, 'ai_drink_id', 'id');
    }
}
