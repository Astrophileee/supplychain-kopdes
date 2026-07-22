<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Petani;
use Faker\Factory as Faker;

class PetaniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 10; $i++) {
            Petani::create([
                'name' => $faker->name,
                'alamat' => $faker->address,
                'no_telp' => $faker->phoneNumber,
            ]);
        }
    }
}
