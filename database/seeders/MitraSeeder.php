<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mitra;
use Faker\Factory as Faker;

class MitraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 5; $i++) {
            Mitra::create([
                'name' => $faker->company,
                'alamat' => $faker->address,
                'kontak_mitra' => $faker->phoneNumber,
            ]);
        }
    }
}
