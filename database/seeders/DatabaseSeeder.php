<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Organization::query()->firstOrCreate(
            ['slug' => 'demo'],
            [
                'name' => 'Demo Sales Co.',
                'invite_code' => 'DEMO0001',
            ],
        );
    }
}
