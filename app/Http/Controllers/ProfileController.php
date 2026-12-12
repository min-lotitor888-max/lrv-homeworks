<?php

namespace App\Http\Controllers;

class ProfileController extends Controller
{
    /**
     * Страница с данными авторизованного пользователя.
     */
    public function index()
    {
        return view('profile', ['user' => auth()->user()]);
    }
}
