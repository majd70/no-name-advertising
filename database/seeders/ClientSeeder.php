<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

/**
 * Image strategy: logo column left NULL. Client::logoUrl() falls back to
 * /placeholder.svg with tone=line — a hairline-bordered card showing the
 * brand name in black on white. Reads naturally as a logo wall.
 *
 * To use real logos: drop SVG/PNG into public/storage/clients/<name>.svg and
 * set the logo column to that path (or to a full https URL).
 */
class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'Aurora Capital'],
            ['name' => 'MIRA Cosmetics'],
            ['name' => 'ARQ Studio'],
            ['name' => 'NOOR Parfums'],
            ['name' => 'Plinth Co.'],
            ['name' => 'Halcyon Hotels'],
            ['name' => 'Monolith Industrial'],
            ['name' => 'Okean Foundation'],
            ['name' => 'Vellum Books'],
            ['name' => 'Helix Pharma'],
            ['name' => 'Cardinal Coffee'],
            ['name' => 'Tessera Tile'],
        ];

        foreach ($clients as $i => $c) {
            Client::updateOrCreate(
                ['name' => $c['name']],
                [
                    'logo'         => null,
                    'website'      => null,
                    'order'        => $i + 1,
                    'is_published' => true,
                ]
            );
        }
    }
}
