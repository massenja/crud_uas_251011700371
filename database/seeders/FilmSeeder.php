<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $films = [
            ['gambar' => 'oppenheimer.jpg', 'judul' => 'Oppenheimer', 'genre' => 'Drama', 'sutradara' => 'Christopher Nolan', 'tahun_rilis' => 2023],
            ['gambar' => 'the-batman.jpg', 'judul' => 'The Batman', 'genre' => 'Action', 'sutradara' => 'Matt Reeves', 'tahun_rilis' => 2022],
            ['gambar' => 'parasite.jpg', 'judul' => 'Parasite', 'genre' => 'Drama', 'sutradara' => 'Bong Joon-ho', 'tahun_rilis' => 2019],
            ['gambar' => 'inside-out-2.jpg', 'judul' => 'Inside Out 2', 'genre' => 'Drama', 'sutradara' => 'Kelsey Mann', 'tahun_rilis' => 2024],
            ['gambar' => 'interstellar.jpg', 'judul' => 'Interstellar', 'genre' => 'Sci-Fi', 'sutradara' => 'Christopher Nolan', 'tahun_rilis' => 2014],
            ['gambar' => 'spider-man-no-way-home.jpg', 'judul' => 'Spider-Man: No Way Home', 'genre' => 'Action', 'sutradara' => 'Jon Watts', 'tahun_rilis' => 2021],
            ['gambar' => 'a-quiet-place.jpg', 'judul' => 'A Quiet Place', 'genre' => 'Horror', 'sutradara' => 'John Krasinski', 'tahun_rilis' => 2018],
        ];

        foreach ($films as $film) {
            Film::updateOrCreate(['judul' => $film['judul']], $film);
        }

        if (function_exists('imagecreatetruecolor')) {
            $folder = public_path('uploads/films');
            if (! is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $colors = [
                'oppenheimer.jpg' => [145, 49, 38],
                'the-batman.jpg' => [51, 55, 69],
                'parasite.jpg' => [48, 79, 92],
                'inside-out-2.jpg' => [93, 96, 161],
                'interstellar.jpg' => [34, 58, 82],
                'spider-man-no-way-home.jpg' => [143, 38, 54],
                'a-quiet-place.jpg' => [65, 74, 82],
            ];

            foreach ($films as $film) {
                $path = $folder.DIRECTORY_SEPARATOR.$film['gambar'];
                if (file_exists($path)) {
                    continue;
                }

                $rgb = $colors[$film['gambar']];
                $image = imagecreatetruecolor(600, 900);
                $background = imagecolorallocate($image, $rgb[0], $rgb[1], $rgb[2]);
                $accent = imagecolorallocate($image, 212, 175, 55);
                $white = imagecolorallocate($image, 255, 255, 255);
                imagefill($image, 0, 0, $background);
                imagefilledrectangle($image, 24, 24, 575, 875, $accent);
                imagefilledrectangle($image, 32, 32, 567, 867, $background);
                imagefilledrectangle($image, 32, 650, 567, 867, $accent);
                imagestring($image, 5, 48, 680, strtoupper($film['judul']), $white);
                imagestring($image, 3, 48, 710, 'LAYAR KITA BIOSKOP', $white);
                imagejpeg($image, $path, 88);
                imagedestroy($image);
            }
        }
    }
}
