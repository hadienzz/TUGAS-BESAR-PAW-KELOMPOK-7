<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('gym:admin {email} {--name=Pengelola Gym} {--role=owner}', function (): int {
    $password = $this->secret('Kata sandi (minimal 10 karakter)');
    $data = Validator::make([
        'name' => $this->option('name'),
        'email' => $this->argument('email'),
        'password' => $password,
        'role' => $this->option('role'),
    ], [
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', Password::min(10), 'max:72'],
        'role' => ['required', 'in:owner,staf'],
    ]);

    if ($data->fails()) {
        foreach ($data->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    User::create($data->validated());
    $this->info('Akun pengelola dibuat.');

    return 0;
})->purpose('Buat akun pengelola gym');
