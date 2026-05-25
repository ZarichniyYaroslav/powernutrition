<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contacts()
    {
        return view('pages.contacts');
    }

    public function contactSend(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        // В реальному проекті — відправка пошти або збереження в БД.
        // Для демо просто повертаємо повідомлення про успіх.
        return redirect()->route('contacts')->with('success', 'Дякуємо! Ваше повідомлення надіслано.');
    }
}
