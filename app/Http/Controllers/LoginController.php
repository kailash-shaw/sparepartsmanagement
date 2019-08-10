<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login()
    {
        if(Auth::check()){
            return redirect('calculation');
        }
       return view('auth.login');
    }


    public function authenticate(Request $request)
    {

        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'exists:users'],
            'password' => ['required', 'string', 'min:6'],
        ]);


        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Authentication passed...
            return redirect()->intended('calculation');
        }
    }

    public function register(Request $request)
    {
        
        if ($request->isMethod('get')) {
           return view('auth.register');
        } else {

            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ]);
            User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]);
            $request->session()->flash('alert-type', 'alert-info');
            $request->session()->flash('msg', 'You have successful registered.');
            return redirect('login');
        }

    }
    
    public function forgetPassword(Request $request){
        if ($request->isMethod('get')) {
           return view('auth.forget-password');
        } else {
            return 'under construction';
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flush();
        $request->session()->flash('alert-type', 'alert-success');
        $request->session()->flash('msg', 'You have successful logout.');
        return redirect('login');
    }


}
