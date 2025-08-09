<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Authcontroller extends Controller
{
    public function login()
    {
        // $user = $request->user();
        return view("auth.login");
    }
     public function register()
    {
        // $user = $request->user();
        return view("auth.register");
    }
}
