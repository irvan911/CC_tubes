<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Rendang Daging', 'Lauk', 'Daging sapi empuk dimasak santan dan rempah hingga meresap.', 28000, '🥩'],
            ['Ayam Pop', 'Lauk', 'Ayam rebus bumbu khas Minang, disajikan dengan sambal merah.', 22000, '🍗'],
            ['Ayam Bakar Padang', 'Lauk', 'Ayam bakar dengan bumbu kuning dan kuah gulai.', 24000, '🍗'],
            ['Dendeng Balado', 'Lauk', 'Dendeng sapi tipis digoreng renyah, disiram sambal balado.', 27000, '🌶️'],
            ['Gulai Ikan', 'Lauk', 'Ikan segar dalam kuah gulai kuning gurih.', 23000, '🐟'],
            ['Gulai Cancang', 'Lauk', 'Potongan daging dan tetelan dalam gulai kental.', 26000, '🍲'],
            ['Gulai Otak', 'Lauk', 'Otak sapi lembut dengan kuah gulai berempah.', 20000, '🍲'],
            ['Sate Padang', 'Lauk', 'Sate daging dengan kuah kental kuning khas Padang.', 25000, '🍢'],
            ['Telur Balado', 'Lauk', 'Telur rebus digoreng dan dibalut sambal balado.', 8000, '🥚'],
            ['Daun Singkong Rebus', 'Sayur', 'Daun singkong rebus lembut, pelengkap wajib.', 6000, '🥬'],
            ['Gulai Nangka', 'Sayur', 'Nangka muda dimasak santan gurih.', 7000, '🥘'],
            ['Sambal Ijo', 'Sayur', 'Sambal cabai hijau segar khas Padang.', 3000, '🌶️'],
            ['Nasi Putih', 'Nasi', 'Nasi putih hangat.', 5000, '🍚'],
            ['Es Teh Manis', 'Minuman', 'Teh dingin manis menyegarkan.', 5000, '🧋'],
            ['Teh Talua', 'Minuman', 'Teh telur khas Minang, hangat dan bertenaga.', 12000, '☕'],
            ['Es Jeruk', 'Minuman', 'Jeruk peras segar dengan es batu.', 8000, '🍊'],
            ['Kerupuk Jangek', 'Camilan', 'Kerupuk kulit sapi renyah.', 6000, '🍘'],
        ];

        foreach ($data as [$name, $cat, $desc, $price, $emoji]) {
            Menu::updateOrCreate(
                ['name' => $name],
                ['category' => $cat, 'description' => $desc, 'price' => $price, 'emoji' => $emoji, 'is_available' => true]
            );
        }
    }
}
