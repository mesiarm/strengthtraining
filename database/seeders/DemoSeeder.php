<?php

namespace Database\Seeders;

use App\Actions\CreateSampleTrainings;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * A test account with sample trainings, for local development only.
     */
    public function run(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $user = User::where('email', 'test@example.com')->first()
            ?? User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);

        app(CreateSampleTrainings::class)($user);
    }
}
