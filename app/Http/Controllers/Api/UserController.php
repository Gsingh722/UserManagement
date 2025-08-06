<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    
    public function index(Request $request)
    {
        $role = $request->query('role');
        $users = Role::where('name', $role)->first()?->users()->get();
        return response()->json($users);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'full_name' => 'required',
            'roles' => 'required|array',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
    
        $user = User::create([
            'email' => $request->email,
            'full_name' => $request->full_name,
            'password' => bcrypt('password'),
        ]);
    
        $user->roles()->sync($request->roles);
    
        return response()->json(['message' => 'User created successfully']);
    }
    
}
