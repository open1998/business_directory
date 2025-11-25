<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
       $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

       
        if (Auth::attempt($credentials)) {
            return redirect('/dashboard');
        }

       
        return back()->with('error', 'Invalid login details');
    }

   
    
}
