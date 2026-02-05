<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'phone',
        'user_id',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'response_date' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Accessor для отображения статуса
    public function getSubjectDisplayAttribute()
    {
        $subjects = [
            'technical' => 'Техническая проблема',
            'payment' => 'Вопрос по оплате',
            'schedule' => 'Расписание и маршруты',
            'suggestion' => 'Предложение по улучшению',
            'other' => 'Другое'
        ];
        
        return $subjects[$this->subject] ?? $this->subject;
    }
}