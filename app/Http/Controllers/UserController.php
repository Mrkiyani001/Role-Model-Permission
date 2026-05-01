<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequests\LoginRequest;
use App\Http\Requests\UserRequests\RegisterRequest;
use App\Http\Requests\UserRequests\UpdateUserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create(RegisterRequest $request){
        $data = $request->validated();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'job_title' => $data['job_title'],
            'is_active' => $data['is_active'],
        ]);
            $user->assignRole($data['role']);
        if($data['permissions']){
            $user->syncPermissions($data['permissions']);
        }
        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ], 201);
    }

    public function update(UpdateUserRequest $request) {
        $data = $request->validated();
        $user = User::findOrFail($data['id']);
        $user->update($data);
        if(isset($data['permissions'])){
            $user->syncPermissions($data['permissions']);
        }
        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ], 200);
    }
    public function login(LoginRequest $request) {
        $data = $request->validated();
        $user = User::where('email', $data['email'])->firstOrFail();
        if (!Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid password',
            ], 401);
        }
        if (!$user->is_active) {
            return response()->json([
                'message' => 'User is not active',
            ], 403);
        }
        $token = Auth::login($user);
        return response()->json([
            'message' => 'User logged in successfully',
            'user' => $user,
            'token' => $token
        ], 200);
    }

    

}
