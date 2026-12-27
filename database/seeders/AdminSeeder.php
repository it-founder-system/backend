<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('Siekwowo');
        $email = config('mengsiek8@gmail.com');
        $password = config('meng@123gris');

        if (! is_string($name) || trim($name) === '') {
            throw new InvalidArgumentException('Set ADMIN_NAME before running database seeders.');
        }

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Set a valid ADMIN_EMAIL before running database seeders.');
        }

        if (! is_string($password) || mb_strlen($password) < 12) {
            throw new InvalidArgumentException('Set an ADMIN_PASSWORD of at least 12 characters before running database seeders.');
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = $password;
        $user->role = 'admin';
        $user->save();
    }
}
