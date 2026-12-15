<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class RamenSeeder extends Seeder
{
    public function run(): void
    {
        Menu::truncate();

        $menus = [
            [
                'gambar' => 'menu/ramen1.jpeg',
                'nama_menu' => 'Tori Paitan Classic Ramen',
                'kategori' => 'Ayam',
                'harga' => 44000,
                'deskripsi' => 'Kaldu ayam kolagen putih kental gurih dengan chashu dada ayam panggang, telur ajitama, dan daun bawang.',
                'level_pedas' => 1,
            ],
            [
                'gambar' => 'menu/ramen2.jpeg',
                'nama_menu' => 'Shio Butter Salmon Ramen',
                'kategori' => 'Seafood',
                'harga' => 54000,
                'deskripsi' => 'Kuah shio bening dengan potongan fillet salmon panggang, mentega Hokkaido, dan jagung manis.',
                'level_pedas' => 1,
            ],
            [
                'gambar' => 'menu/ramen3.jpeg',
                'nama_menu' => 'Kuro Garlic Shoyu Ramen',
                'kategori' => 'Sapi',
                'harga' => 48000,
                'deskripsi' => 'Kuah shoyu klasik dengan minyak bawang putih hitam aromatik, irisan daging sapi, dan menma.',
                'level_pedas' => 1,
            ],
            [
                'gambar' => 'menu/ramen4.jpeg',
                'nama_menu' => 'Katsuobushi Dashi Ramen',
                'kategori' => 'Seafood',
                'harga' => 46000,
                'deskripsi' => 'Kaldu ikan bonito asap yang ringan dan umami dengan topping ikan dori goreng tepung serta wakame.',
                'level_pedas' => 1,
            ],
            [
                'gambar' => 'menu/ramen5.jpeg',
                'nama_menu' => 'Miso Corn Truffle Ramen',
                'kategori' => 'Spesial',
                'harga' => 52000,
                'deskripsi' => 'Perpaduan miso putih lembut, minyak truffle aromatik, jamur shiitake, dan jagung manis panggang.',
                'level_pedas' => 1,
            ],
            [
                'gambar' => 'menu/ramen6.jpeg',
                'nama_menu' => 'Curry Tori Katsu Ramen',
                'kategori' => 'Ayam',
                'harga' => 50000,
                'deskripsi' => 'Kuah kari Jepang pedas hangat dengan chicken katsu renyah, telur ajitama, dan kentang panggang.',
                'level_pedas' => 2,
            ],
            [
                'gambar' => 'menu/ramen7.jpeg',
                'nama_menu' => 'Ebi Tempura Shoyu Ramen',
                'kategori' => 'Seafood',
                'harga' => 53000,
                'deskripsi' => 'Ramen kuah shoyu gurih pedas ringan dengan udang ebi tempura renyah dan taburan wijen.',
                'level_pedas' => 2,
            ],
            [
                'gambar' => 'menu/ramen8.jpeg',
                'nama_menu' => 'Gyuniku Blackpepper Ramen',
                'kategori' => 'Sapi',
                'harga' => 51000,
                'deskripsi' => 'Kaldu tulang sapi dengan tumisan daging sapi lada hitam hangat, bawang bombay, dan nori.',
                'level_pedas' => 2,
            ],
            [
                'gambar' => 'menu/ramen9.jpeg',
                'nama_menu' => 'Yuzu Kosho Chicken Ramen',
                'kategori' => 'Ayam',
                'harga' => 47000,
                'deskripsi' => 'Kaldu ayam segar dengan pasta cabai hijau yuzu yang wangi pedas ringan dan suwiran ayam panggang.',
                'level_pedas' => 2,
            ],
            [
                'gambar' => 'menu/ramen10.jpeg',
                'nama_menu' => 'Abura Mazesoba Original',
                'kategori' => 'Spesial',
                'harga' => 47000,
                'deskripsi' => 'Mie ramen kering tanpa kuah dengan saus tare gurih, minyak cabai ringan, kuning telur, dan daging cincang.',
                'level_pedas' => 2,
            ],
            [
                'gambar' => 'menu/ramen11.jpeg',
                'nama_menu' => 'Red Miso Chashu Ramen',
                'kategori' => 'Ayam',
                'harga' => 49000,
                'deskripsi' => 'Kuah miso merah fermentasi dengan chashu ayam panggang, tauge renyah, dan minyak cabai seimbang.',
                'level_pedas' => 3,
            ],
            [
                'gambar' => 'menu/ramen12.jpeg',
                'nama_menu' => 'Spicy Salmon Mentai Ramen',
                'kategori' => 'Seafood',
                'harga' => 58000,
                'deskripsi' => 'Ramen kuah creamy pedas sedang dengan salmon panggang saus mentai torch dan nori renyah.',
                'level_pedas' => 3,
            ],
            [
                'gambar' => 'menu/ramen13.jpeg',
                'nama_menu' => 'Spicy Teriyaki Beef Ramen',
                'kategori' => 'Sapi',
                'harga' => 52000,
                'deskripsi' => 'Kaldu shoyu pedas sedang dengan irisan daging sapi teriyaki panggang dan taburan wijen sangrai.',
                'level_pedas' => 3,
            ],
            [
                'gambar' => 'menu/ramen14.jpeg',
                'nama_menu' => 'Calamari Chili Oil Ramen',
                'kategori' => 'Seafood',
                'harga' => 51000,
                'deskripsi' => 'Ramen kuah kaldu laut gurih pedas dengan cumi goreng garing dan siraman minyak cabai bawang.',
                'level_pedas' => 3,
            ],
            [
                'gambar' => 'menu/ramen15.jpeg',
                'nama_menu' => 'Tantanmen Sesame Ramen',
                'kategori' => 'Spesial',
                'harga' => 50000,
                'deskripsi' => 'Kuah wijen panggang kental yang gurih pedas dengan daging cincang berbumbu dan pakcoy.',
                'level_pedas' => 3,
            ],
            [
                'gambar' => 'menu/ramen16.jpeg',
                'nama_menu' => 'Kuro Spicy Beef Ramen',
                'kategori' => 'Sapi',
                'harga' => 53000,
                'deskripsi' => 'Kaldu wijen hitam pekat dipadukan pasta cabai panggang dan irisan daging sapi asap yang tajam.',
                'level_pedas' => 4,
            ],
            [
                'gambar' => 'menu/ramen17.jpeg',
                'nama_menu' => 'Spicy Miso Tori Tantamen',
                'kategori' => 'Ayam',
                'harga' => 50000,
                'deskripsi' => 'Ramen kuah miso merah pedas nendang dengan ayam cincang berbumbu cabai dan telur ajitama.',
                'level_pedas' => 4,
            ],
            [
                'gambar' => 'menu/ramen18.jpeg',
                'nama_menu' => 'Fire Ebi Karai Ramen',
                'kategori' => 'Seafood',
                'harga' => 55000,
                'deskripsi' => 'Kaldu udang pekat dengan pasta cabai panggang, udang kupas bakar, dan minyak cabai merah.',
                'level_pedas' => 4,
            ],
            [
                'gambar' => 'menu/ramen19.jpeg',
                'nama_menu' => 'Volcano Gyudon Ramen',
                'kategori' => 'Sapi',
                'harga' => 54000,
                'deskripsi' => 'Ramen kaldu sapi pekat dengan siraman saus sambal tare pedas, cabai iris segar, dan onsen egg.',
                'level_pedas' => 4,
            ],
            [
                'gambar' => 'menu/ramen20.jpeg',
                'nama_menu' => 'Mazesoba Chili Lava',
                'kategori' => 'Spesial',
                'harga' => 49000,
                'deskripsi' => 'Ramen kering pedas tajam dengan bumbu chili oil pekat, bawang putih goreng, dan rumput laut.',
                'level_pedas' => 4,
            ],
            [
                'gambar' => 'menu/ramen21.jpeg',
                'nama_menu' => 'Akai Hell Tonkotsu Ramen',
                'kategori' => 'Ayam',
                'harga' => 54000,
                'deskripsi' => 'Kaldu tulang gurih kental dengan minyak cabai ekstra pedas khas Jepang, chashu ayam, dan nori.',
                'level_pedas' => 5,
            ],
            [
                'gambar' => 'menu/ramen22.jpeg',
                'nama_menu' => 'Jigoku Wagyu Spicy Ramen',
                'kategori' => 'Sapi',
                'harga' => 62000,
                'deskripsi' => 'Ramen level tertinggi dengan irisan daging sapi panggang, pasta cabai rawit Jepang, dan kuah bara pekat.',
                'level_pedas' => 5,
            ],
            [
                'gambar' => 'menu/ramen23.jpeg',
                'nama_menu' => 'Inferno Seafood Karai Ramen',
                'kategori' => 'Seafood',
                'harga' => 57000,
                'deskripsi' => 'Kuah kaldu ikan dan udang ekstra pedas membara dengan topping ikan dori, cumi, dan cabai kering.',
                'level_pedas' => 5,
            ],
            [
                'gambar' => 'menu/ramen24.jpeg',
                'nama_menu' => 'Oni Spicy Mala Ramen',
                'kategori' => 'Spesial',
                'harga' => 55000,
                'deskripsi' => 'Ramen kuah mala pedas kebas dengan lada Sichuan, cabai kering utuh, dan daging cincang pedas.',
                'level_pedas' => 5,
            ],
            [
                'gambar' => 'menu/ramen25.jpeg',
                'nama_menu' => 'Volcano Karaage Ramen',
                'kategori' => 'Ayam',
                'harga' => 53000,
                'deskripsi' => 'Ramen kuah cabai neraka dengan ayam karaage renyah berbalut saus pedas ekstrem dan jagung manis.',
                'level_pedas' => 5,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}