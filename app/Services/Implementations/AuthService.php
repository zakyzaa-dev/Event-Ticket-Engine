<?php

namespace App\Services\Implementations;

use App\Exceptions\AuthException;
use App\Models\User;
use App\Services\Interfaces\IAuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Override;

class AuthService implements IAuthService
{
    #[Override]
    public function register(array $data)
    {
        /** @var User $newUser */
        $newUser = User::create($data);
        $token = $newUser->createToken('token_auth')->plainTextToken;

        return [
            'name' => $newUser->name,
            'email' => $newUser->email,
            'token_type' => 'Bearer',
            'token' => $token
        ];
    }

    #[Override]
    public function login(array $creds)
    {
        $user = User::where('email', $creds['email'])->first();

        if ( !$user || !Hash::check($creds['password'], $user->password)){
            throw new AuthException(
                message: "Email or password wrong",
                code: 422
            );
        }

        /** @var User $user */
        $token = $user->createToken('token_auth')->plainTextToken;

        return [
            'name' => $user->name,
            'email' => $user->email,
            'token_type' => 'Bearer',
            'token' => $token
        ];
    }

    #[Override]
    public function logout(User $user)
    {
        /** @var PersonalAccessToken $token */
        $token = $user->currentAccessToken();

        if (!$token){
            throw new AuthException("Invalid token or already logout", 401);
        }

        $token->delete();
    }
}
