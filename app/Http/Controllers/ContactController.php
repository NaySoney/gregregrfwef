<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = [
            [
                'type' => 'Телефон',
                'value' => '+7 (918) 048-40-43',
                'icon' => 'fas fa-phone'
            ],
            [
                'type' => 'Email',
                'value' => 'support@starkindustries.ru',
                'icon' => 'fas fa-envelope'
            ],
            [
                'type' => 'Адрес',
                'value' => 'Москва, ул. Тверская, д. 7',
                'icon' => 'fas fa-map-marker-alt'
            ],
            [
                'type' => 'Часы работы',
                'value' => 'Пн-Пт: 9:00-20:00, Сб-Вс: 10:00-18:00',
                'icon' => 'fas fa-clock'
            ]
        ];

        $points = [
            [
                'name' => 'Центральный вокзал',
                'address' => 'Москва, Комсомольская пл., 3',
                'hours' => 'Круглосуточно'
            ],
            [
                'name' => 'Автостанция "Южные ворота"',
                'address' => 'Москва, ул. Краснодарская, 57',
                'hours' => '6:00-24:00'
            ],
            [
                'name' => 'ТЦ "Мегаполис"',
                'address' => 'Москва, ул. Ленинградская, 12',
                'hours' => '10:00-22:00'
            ]
        ];

        return view('contacts', compact('contacts', 'points'));
    }
}