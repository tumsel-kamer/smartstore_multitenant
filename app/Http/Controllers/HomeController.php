<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index', [
            'title' => 'Welcome to SmartStore',
            'auth' => Auth::user()
        ]);
    }
}
