<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Re-running this seeder is safe (idempotent updateOrCreate).
     * To wipe and re-seed: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        $this->call([
            PortfolioSeeder::class,
            TeamSeeder::class,
            ClientSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
