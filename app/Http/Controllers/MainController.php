<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MainController extends Controller
{
    public function new_page(): View
    {
        return view('new_page');
    }

    public function tests(Request $request)
    {
        // authenticated user data
        $id = auth()->user()->id;
        // or
        $id = $request->user()->id;

        echo $id;

        $username = auth()->user()->email;
        // or
        $username = $request->user()->email;

        echo $username;
    }

    public function new_public_page(): View
    {
        return view('new_public_page');
    }

    public function logout()
    {
        Auth::logout();

        // destroy session and regenerate token
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }
}
