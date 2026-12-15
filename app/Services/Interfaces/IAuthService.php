<?php

namespace App\Services\Interfaces;

use App\Models\User;

interface IAuthService
{
    public function login(array $creds);
    public function register(array $data);
    public function logout(User $user);
}
