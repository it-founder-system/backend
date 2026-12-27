<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'IT Skill Finder API',
    description: 'API for user authentication and IT skill assessment.'
)]
#[OA\Tag(name: 'Auth', description: 'Register, authenticate, and manage JWT sessions.')]
#[OA\SecurityScheme(securityScheme: 'bearerAuth', type: 'http', scheme: 'bearer', bearerFormat: 'JWT')]
abstract class Controller
{
}