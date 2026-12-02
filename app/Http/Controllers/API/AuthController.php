<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Usuario;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Credenciais inválidas'
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function prepareWebLogin(Request $request)
    {
        $user = $request->user();

        $user->web_login_token = Str::random(40);
        $user->save();

        $url = route('login.token', ['token' => $user->web_login_token]);

        return response()->json([
            'redirect_url' => $url
        ]);
    }


    // Recebe o token, faz o login e redireciona.
    public function loginWithToken(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return redirect('/login')->withErrors(['token' => 'Token de acesso ausente.']);
        }

        $user = User::where('web_login_token', $token)->first();

        if (!$user) {
            return redirect('/login')->withErrors(['token' => 'Link de acesso inválido ou expirado.']);
        }

        $user->web_login_token = null;
        $user->save();

        Auth::login($user);

        return redirect('/');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }
}
