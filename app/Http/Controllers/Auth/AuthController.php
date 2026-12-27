<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth) {}

    #[OA\Post(
        path: '/api/auth/register',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['name', 'email', 'password', 'password_confirmation'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Dara'),
                new OA\Property(property: 'email', type: 'string', example: 'dara@example.com'),
                new OA\Property(property: 'password', type: 'string', example: 'secret123'),
                new OA\Property(property: 'password_confirmation', type: 'string', example: 'secret123'),
            ]
        )),
        responses: [
            new OA\Response(response: 201, description: 'Registered'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function register(RegisterRequest $request)
    {
        return response()->json([
            'message' => 'Register successful!',
            'data' => $this->auth->register($request->validated()),
        ], 201);
    }

    #[OA\Post(
        path: '/api/auth/login',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email', type: 'string', example: 'dara@example.com'),
                new OA\Property(property: 'password', type: 'string', example: 'secret123'),
            ]
        )),
        responses: [
            new OA\Response(response: 200, description: 'Token returned'),
            new OA\Response(response: 401, description: 'Wrong email or password'),
        ]
    )]
    public function login(LoginRequest $request)
    {
        $result = $this->auth->login($request->validated());

        return $result
             ? response()->json($result)
             : response()->json(['message' => 'Wrong email or password'], 401);
    }

    #[OA\Get(
        path: '/api/auth/me',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Current user'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function me(Request $request): JsonResponse
    {
        $user = $request->user('api');
        abort_unless($user instanceof User, 401);

        return response()->json($user->load('university'));
    }

    #[OA\Patch(
        path: '/api/auth/me',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Dara'),
                new OA\Property(property: 'email', type: 'string', example: 'dara@example.com'),
                new OA\Property(property: 'university_id', type: 'integer', nullable: true, example: 1),
            ]
        )),
        responses: [
            new OA\Response(response: 200, description: 'Profile updated'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user('api');
        abort_unless($user instanceof User, 401);

        $profile = $request->validated();

        if (isset($profile['email']) && $profile['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        $user->fill($profile);
        $user->save();

        return response()->json($user->refresh()->load('university'));
    }

    #[OA\Put(
        path: '/api/auth/me/password',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['current_password', 'password', 'password_confirmation'],
            properties: [
                new OA\Property(property: 'current_password', type: 'string', format: 'password'),
                new OA\Property(property: 'password', type: 'string', format: 'password', example: 'NewSecure123'),
                new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'NewSecure123'),
            ]
        )),
        responses: [
            new OA\Response(response: 200, description: 'Password changed'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 422, description: 'Current password or new password is invalid'),
        ]
    )]
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $user = $request->user('api');
        abort_unless($user instanceof User, 401);

        $user->password = $request->validated('password');
        $user->save();

        return response()->json(['message' => 'Password changed successfully.']);
    }

    #[OA\Post(
        path: '/api/auth/refresh',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'New token'),
            new OA\Response(response: 401, description: 'Please log in again'),
        ]
    )]
    public function refresh()
    {
        try {
            return response()->json($this->auth->refresh());
        } catch (JWTException) {
            return response()->json(['message' => 'Please log in again'], 401);
        }
    }

    #[OA\Post(
        path: '/api/auth/logout',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Logged out'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function logout()
    {
        $this->auth->logout();

        return response()->json(['message' => 'Logout successful!']);
    }
}
