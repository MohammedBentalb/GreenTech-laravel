<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller {
    public function showAll(){
        $users = User::all()->where('id', "!=", Auth::id());
        $roles = Role::all();
        return view('users', ['users' => $users, 'roles' => $roles]);
    }

    public function show(User $user){
        $userRoles = $user->roles;
        $allRoles  = Role::all();
    }

    public function ModifyRoles(Request $request, User $user){
        $validated = $request->validate([
            "roles" => ["array"],
            "roles.*" => [Rule::exists("roles", "id")]
        ]);
        $user->roles()->sync($validated["roles"] ?? []);
        return back()->with('success', "roles have been updated successfully");
    }
}
