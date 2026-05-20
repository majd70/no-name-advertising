<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        // Generic SVG placeholders via dummyimage.com.
        // Replace with real client logos in public/storage/clients/*.svg.
        $clients = [
            ['name' => 'Aurora Capital',     'logo' => 'https://dummyimage.com/400x160/000/fff&text=AURORA',     'website' => 'https://aurora.example'],
            ['name' => 'MIRA Cosmetics',     'logo' => 'https://dummyimage.com/400x160/000/fff&text=MIRA',       'website' => 'https://mira.example'],
            ['name' => 'ARQ Studio',         'logo' => 'https://dummyimage.com/400x160/000/fff&text=ARQ',        'website' => 'https://arq.example'],
            ['name' => 'NOOR Parfums',       'logo' => 'https://dummyimage.com/400x160/000/fff&text=NOOR',       'website' => 'https://noor.example'],
            ['name' => 'Plinth Co.',         'logo' => 'https://dummyimage.com/400x160/000/fff&text=PLINTH',     'website' => 'https://plinth.example'],
            ['name' => 'Halcyon Hotels',     'logo' => 'https://dummyimage.com/400x160/000/fff&text=HALCYON',    'website' => 'https://halcyon.example'],
            ['name' => 'Monolith Industrial','logo' => 'https://dummyimage.com/400x160/000/fff&text=MONOLITH',   'website' => null],
            ['name' => 'Okean Foundation',   'logo' => 'https://dummyimage.com/400x160/000/fff&text=OKEAN',      'website' => null],
            ['name' => 'Vellum Books',       'logo' => 'https://dummyimage.com/400x160/000/fff&text=VELLUM',     'website' => null],
            ['name' => 'Helix Pharma',       'logo' => 'https://dummyimage.com/400x160/000/fff&text=HELIX',      'website' => null],
            ['name' => 'Cardinal Coffee',    'logo' => 'https://dummyimage.com/400x160/000/fff&text=CARDINAL',   'website' => null],
            ['name' => 'Tessera Tile',       'logo' => 'https://dummyimage.com/400x160/000/fff&text=TESSERA',    'website' => null],
        ];

        foreach ($clients as $i => $c) {
            Client::updateOrCreate(
                ['name' => $c['name']],
                array_merge($c, ['order' => $i + 1, 'is_published' => true])
            );
        }
    }
}
