<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthControoller extends Controller {

    public function loginView(){
        return view('auth.login');
    }

    public function login(Request $request){
        $request->validate([
            "email" => ['required', 'email'],
            "password" => ["required", 'string', 'min:8']
        ],[
            "email.required" => ['Email is required'],
            "email.email" => ['Wrong Email Format'],
            "password.required" => ['Password iS Required'],
            "password.string" => ['Wrong password Format'],
            "password.min" => ['Password too short'],
        ]);

        if(Auth::attempt($request->only("email", "password"))){
            $request->session()->regenerate();
            // $user = Auth::user();
            $user = User::where('email', $request->get('email'))->first();
            return $user->roles()->where('name', "ROLE_USER")->exists() ? redirect()->intended('/') : redirect()->intended('/'); 
        }
        return back()->withErrors(['server' => "Invalid Credentials"]);
    }
        
    public function registerView(){
        return view('auth.register');
    }

    public function register(Request $request){
        $request->validate([
            "email" => ['required', 'email', Rule::unique('users', 'email')],
            "password" => ["required", 'string', 'min:8'],
            "name" => ["required", 'string', 'min:3']
        ],[
            "email.required" => ['Email is required'],
            "email.email" => ['Wrong Email Format'],
            "email.unique" => ['Email Already Taken'],
            "password.required" => ['Password iS Required'],
            "password.string" => ['Wrong password Format'],
            "password.min" => ['Password too short'],
            "name.required" => ['Name iS Required'],
            "name.string" => ['Wrong Name Format'],
            "name.min" => ['Name too short'],
        ]);

        $user = User::create($request->only("name", "email", "password"));
        $defaultRole = Role::where('name', 'ROLE_USER')->first();
        if($defaultRole) $user->roles()->attach($defaultRole->id);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->intended('/');   
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'logged out successfuly');

    }
}
