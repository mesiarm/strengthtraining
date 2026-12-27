<?php

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('user:password {email}', function (string $email) {
    $password = $this->secret('Nové heslo (aspoň 8 znakov)');

    if (strlen((string) $password) < 8) {
        $this->error('Heslo musí mať aspoň 8 znakov.');

        return 1;
    }

    $user = User::firstOrNew(['email' => Str::lower($email)]);
    $user->name ??= Str::before($email, '@');
    $user->password = $password; // hashed by the model cast
    $user->save();

    $this->info($user->wasRecentlyCreated ? "Účet {$user->email} je vytvorený." : "Heslo pre {$user->email} je zmenené.");
})->purpose('Set a password for a user, creating the account if needed');
