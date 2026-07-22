<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HasilPanen;
use App\Models\Petani;
use Faker\Factory as Faker;

class HasilPanenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $petanis = Petani::all();
        
        if($petanis->count() == 0) {
            return;
        }

        $komoditasList = ['Bawang Putih', 'Jagung', 'Padi', 'Kentang', 'Singkong', 'Kacang Tanah', 'Kedelai', 'Tomat', 'Bawang Merah', 'Cabai Merah', 'Cabai Rawit', 'Wortel', 'Kubis', 'Ubi Jalar'];

        for ($i = 0; $i < 20; $i++) {
            HasilPanen::create([
                'id_petani' => $petanis->random()->id,
                'nama_komoditas' => $faker->randomElement($komoditasList),
                'jumlah_stok' => $faker->numberBetween(50, 1500),
                'tanggal_masuk' => $faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
                'kualitas' => $faker->randomFloat(1, 7.0, 9.9), // Contoh kualitas fisik 7.0 - 9.9
                'label_prioritas' => null, // Dibiarkan null agar bisa di-generate
            ]);
        }
    }
}
