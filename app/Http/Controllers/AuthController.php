<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index(){
        return view('Auth.register');
    }

    public function store(Request $request){
        // dd($request);
        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,',
            'password' => 'required|min:8'
        ]);

        User::create($data);
        
        return redirect(route('users.login'));
    }

    public function login(){
        return view('Auth.login');
    }

    public function authenticate(Request $request){
        // if($request->remember){dd("yes");}else{dd("no");};
        $user = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth ::attempt($user)) {
            $request->session()->regenerate();
            
            $user = User::where('email', $request->email)->first();
            if($request->remember){
                $remember = true;
            }else{
                $remember = false;
            }
            Auth::login($user, $remember);
            // dd(Auth::user());
            return redirect()->intended('/posts');
        }

        return back()->withErrors([
            'email' => 'هذا الحساب غير موجود',
        ])->onlyInput('email');

    }

    public function logout(Request $request){
        Auth::logout();
 
        $request->session()->invalidate();
    
        $request->session()->regenerateToken();
    
        return redirect('/posts/login');
    }
}
