<?php

namespace App\Http\Controllers;

use App\Business\AbilitiesResolver;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    //
    public function login()
    {
        $user = User::where('email', request('email'))
            ->first();

        if ($user && Hash::check(request('password'), $user->password)) {
            $abilities = AbilitiesResolver::resolve($user, request('permission'));
            $token = $user->createToken('login', $abilities);

            return [
                'token' => $token->plainTextToken,
            ];
        }
        return response()->json([
            'message' => 'Invalid credentials.',
        ], 401);
    }

    
}
