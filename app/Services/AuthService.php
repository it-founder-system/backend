<?php


namespace App\Services;

use App\Repositories\UserRepositoryInterface;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

class AuthService
{
    public function __construct(private UserRepositoryInterface $users) {}

    public function register(array $data): array
    {
        $user = $this->users->create($data);

        return $this->tokenData($this->guard()->login($user));
    }

    public function login(array $credentials): ?array
    {
        $token = $this->guard()->attempt($credentials);

        return $token ? $this->tokenData($token) : null;
    }

    public function refresh(): array
    {
        return $this->tokenData($this->guard()->refresh());
    }

    public function logout(): void
    {
        $this->guard()->logout();
    }

    private function guard(): JWTGuard
    {
        return auth('api');
    }

    private function tokenData(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
        ];
    }
}