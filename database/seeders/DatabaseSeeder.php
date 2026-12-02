<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Internal Admin',
            'email' => 'internal@pkseunsri.or.id',
            'password' => Hash::make(
                env('ADMIN_INITIAL_PASSWORD')
                    ?? throw new \RuntimeException('Set ADMIN_INITIAL_PASSWORD dulu')
            ),
            'role' => 'INTERNAL',
        ]);
    }
}
