<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Sin WithoutModelEvents: ModelBase necesita sus eventos para auditar.
     */
    public function run(): void
    {
        $this->call(PosSeeder::class);
    }
}
