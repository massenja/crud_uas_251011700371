<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['gambar' => 'popcorn-karamel.jpg', 'nama_menu' => 'Popcorn Karamel', 'kategori' => 'Makanan', 'harga' => 30000],
            ['gambar' => 'soda-cola.jpg', 'nama_menu' => 'Soda Cola', 'kategori' => 'Minuman', 'harga' => 22000],
            ['gambar' => 'hotdog-klasik.jpg', 'nama_menu' => 'Hotdog Klasik', 'kategori' => 'Makanan', 'harga' => 35000],
            ['gambar' => 'combo-berdua.jpg', 'nama_menu' => 'Combo Berdua', 'kategori' => 'Combo', 'harga' => 55000],
            ['gambar' => 'nachos-keju.jpg', 'nama_menu' => 'Nachos Keju', 'kategori' => 'Makanan', 'harga' => 38000],
            ['gambar' => 'lemon-tea.jpg', 'nama_menu' => 'Lemon Tea', 'kategori' => 'Minuman', 'harga' => 24000],
            ['gambar' => 'donat-cokelat.jpg', 'nama_menu' => 'Donat Cokelat', 'kategori' => 'Makanan', 'harga' => 28000],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(['nama_menu' => $menu['nama_menu']], $menu);
        }

        if (function_exists('imagecreatetruecolor')) {
            $folder = public_path('uploads/menus');
            if (! is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $colors = [
                'popcorn-karamel.jpg' => [161, 98, 25],
                'soda-cola.jpg' => [123, 38, 42],
                'hotdog-klasik.jpg' => [135, 80, 42],
                'combo-berdua.jpg' => [160, 112, 23],
                'nachos-keju.jpg' => [178, 132, 48],
                'lemon-tea.jpg' => [169, 151, 47],
                'donat-cokelat.jpg' => [105, 68, 48],
            ];

            foreach ($menus as $menu) {
                $path = $folder.DIRECTORY_SEPARATOR.$menu['gambar'];
                if (file_exists($path)) {
                    continue;
                }

                $rgb = $colors[$menu['gambar']];
                $image = imagecreatetruecolor(700, 500);
                $background = imagecolorallocate($image, $rgb[0], $rgb[1], $rgb[2]);
                $gold = imagecolorallocate($image, 245, 158, 11);
                $white = imagecolorallocate($image, 255, 255, 255);
                imagefill($image, 0, 0, $background);
                imagefilledrectangle($image, 24, 24, 675, 475, $gold);
                imagefilledrectangle($image, 32, 32, 667, 467, $background);
                imagestring($image, 5, 48, 340, strtoupper($menu['nama_menu']), $white);
                imagestring($image, 3, 48, 370, 'JAJAN BIOSKOP', $white);
                imagejpeg($image, $path, 88);
                imagedestroy($image);
            }
        }
    }
}
