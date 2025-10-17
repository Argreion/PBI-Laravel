<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('home');
    }

    public function menu()
{
    $menus = [
        [
            'name' => 'Nasi Goreng Spesial',
            'desc' => 'Ayam, telur, dan topping istimewa.',
            'image' => asset('images/Nasi Goreng Spesial.jpeg')
        ],
        [
            'name' => 'Nasi Goreng Seafood',
            'desc' => 'Udang, cumi, dan bumbu rahasia.',
            'image' => asset('images/Nasi Goreng Seafood.jpg')
        ],
        [
            'name' => 'Nasi Goreng Kampung',
            'desc' => 'Tradisional dengan rasa otentik.',
            'image' => asset('images/Nasi Goreng Kampung.jpg')
        ],
        [
            'name' => 'Nasi Goreng Jawa',
            'desc' => 'Rempah khas dengan cita rasa pedas manis.',
            'image' => asset('images/Nasi Goreng Jawa.jpg')
        ],
        [
            'name' => 'Nasi Goreng Telur',
            'desc' => 'Simpel tapi nagih setiap saat.',
            'image' => asset('images/Nasi Goreng Telur.jpg')
        ],
        [
            'name' => 'Es Teh Manis',
            'desc' => 'Segar dan manis, cocok untuk semua menu.',
            'image' => asset('images/Es teh.jpeg')
        ],
        [
            'name' => 'Es Kopi Susu',
            'desc' => 'Kopi creamy dengan rasa pas untuk malam.',
            'image' => asset('images/Es Kopi Susu.jpg')
        ],
        [
            'name' => 'Jus Jeruk',
            'desc' => 'Perasan jeruk segar penuh vitamin.',
            'image' => asset('images/Jus Jeruk.jpg')
        ],
    ];

    return view('menu', compact('menus'));
}


    public function testi() {
        $testimonis = [
            ['name'=>'Tama', 'text'=>'Nasi goreng e wenak rek!'],
            ['name'=>'Hafiz', 'text'=>'Porsi ne wakehh poll, murah lagi.'],
            ['name'=>'Rina', 'text'=>'Langganan tiap malam, gak pernah bosan.']
        ];
        return view('testi', compact('testimonis'));
    }

    public function kontak() {
        return view('kontak');
    }
}
