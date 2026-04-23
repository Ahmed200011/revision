<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register()
    {
        dd('this is the register page');
        return view('auth.register');
    }
}
