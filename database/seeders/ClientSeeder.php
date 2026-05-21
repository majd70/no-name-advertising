<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

/**
 * The Clients page renders each entry as a "client portrait" card —
 * a photo of the brand's representative + the brand name. Photos live
 * in storage/app/public/clients/client_XX.png (copied from the project's
 * image-seeding/client_images/ folder). The `logo` column is reused as
 * the photo path (kept for backward compatibility with the model accessor).
 *
 * If you want classic brand logos instead, point `logo` to a
 * `clients/logo_*.png` file (those are still present in the same folder).
 */
class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'Aurora Capital',      'logo' => 'clients/client_01.png'],
            ['name' => 'MIRA Cosmetics',      'logo' => 'clients/client_02.png'],
            ['name' => 'ARQ Studio',          'logo' => 'clients/client_03.png'],
            ['name' => 'NOOR Parfums',        'logo' => 'clients/client_04.png'],
            ['name' => 'Plinth Co.',          'logo' => 'clients/client_05.png'],
            ['name' => 'Halcyon Hotels',      'logo' => 'clients/client_06.png'],
            ['name' => 'Monolith Industrial', 'logo' => 'clients/client_07.png'],
            ['name' => 'Okean Foundation',    'logo' => 'clients/client_08.png'],
            ['name' => 'Vellum Books',        'logo' => 'clients/client_09.png'],
            ['name' => 'Helix Pharma',        'logo' => 'clients/client_10.png'],
            ['name' => 'Cardinal Coffee',     'logo' => 'clients/client_11.png'],
            ['name' => 'Tessera Tile',        'logo' => 'clients/client_12.png'],
        ];

        foreach ($clients as $i => $c) {
            Client::updateOrCreate(
                ['name' => $c['name']],
                [
                    'logo'         => $c['logo'],
                    'website'      => null,
                    'order'        => $i + 1,
                    'is_published' => true,
                ]
            );
        }
    }
}
