<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'transaction_id',
        'payment_method',
        'amount',
        'status',
        'payment_details'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getPaymentMethodRuAttribute()
    {
        $methods = [
            'card' => 'Банковская карта',
            'mobile' => 'Мобильный платёж',
            'yandex' => 'ЮMoney'
        ];
        
        return $methods[$this->payment_method] ?? $this->payment_method;
    }
}