<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin default user (idempotent)
        User::updateOrCreate(
            ['email' => 'admin@pklmaps.com'],
            [
                'name' => 'Administrator PKL',
                'password' => Hash::make('password'),
            ]
        );

        $this->call([
            CategorySeeder::class,
            MajorSeeder::class,
            PartnerSeeder::class,
        ]);
    }
}
