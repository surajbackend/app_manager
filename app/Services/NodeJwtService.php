<?php

namespace App\Services;

use Firebase\JWT\JWT;

class NodeJwtService
{
    public function generate()
    {
        $user = auth()->user();

        $payload = [
            'id' => $user->id ?? 1,
            'email' => $user->email ?? '',
            'name' => trim(($user->name ?? '') . ' ' . ($user->l_name ?? '')),
            'iat' => time(),
            'exp' => time() + 3600,
            'iss' => 'laravel'
        ];

        return JWT::encode(
            $payload,
            env('NODE_SECRET_KEY'),
            'HS256'
        );
    }
}
