<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileApiController extends Controller
{
    /**
     * Retorna os dados do usuário autenticado.
     * Rota: GET /api/profile
     */
    public function profile(Request $request)
    {
        return response()->json($request->user());

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'profile_photo_url' => $user->profile_photo_url,
        ]);


    }

    public function update(Request $request)
    {
        $user = $request->user();

        // Validação dos dados que vêm do Flutter
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $user->update($validatedData);

        // Retorna o usuário atualizado com uma mensagem de sucesso
        return response()->json([
            'success' => true,
            'message' => 'Perfil atualizado com sucesso!',
            'data' => $user,
        ]);
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validatedData = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validatedData['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Senha atualizada com sucesso!',
        ]);
    }

    /**
     * Deleta a conta do usuário.
     * Rota: DELETE /api/profile
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Revoga todos os tokens de API do usuário
        $user->tokens()->delete();
        // Deleta o usuário
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sua conta foi deletada com sucesso.',
        ]);
    }
}
