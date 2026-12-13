<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $films = [
            [
                'gambar' => '12mile.jpg',
                'judul' => '12 Mile',
                'genre' => 'Drama',
                'sutradara' => 'Rako Prijanto',
                'tahun_rilis' => 2024,
            ],
            [
                'gambar' => '40day.jpg',
                'judul' => '40 Days',
                'genre' => 'Horror',
                'sutradara' => 'Kimo Stamboel',
                'tahun_rilis' => 2024,
            ],
            [
                'gambar' => 'desmber_jani.jpg',
                'judul' => 'Desember Janji',
                'genre' => 'Romance',
                'sutradara' => 'Yandy Laurens',
                'tahun_rilis' => 2024,
            ],
            [
                'gambar' => 'gas_masuk_akal.jpg',
                'judul' => 'Gak Masuk Akal',
                'genre' => 'Horror',
                'sutradara' => 'Muhadkly Acho',
                'tahun_rilis' => 2024,
            ],
            [
                'gambar' => 'hungger_games.jpg',
                'judul' => 'The Hunger Games: Sunrise on the Reaping',
                'genre' => 'Action',
                'sutradara' => 'Francis Lawrence',
                'tahun_rilis' => 2026,
            ],
            [
                'gambar' => 'permafrost.jpg',
                'judul' => 'Permafrost',
                'genre' => 'Adventure',
                'sutradara' => 'Denis Villeneuve',
                'tahun_rilis' => 2025,
            ],
            [
                'gambar' => 'rascal_does_not_dream.jpg',
                'judul' => 'Rascal Does Not Dream of a Dear Friend',
                'genre' => 'Animation',
                'sutradara' => 'Souichi Masui',
                'tahun_rilis' => 2026,
            ],
            [
                'gambar' => 'romano.jpg',
                'judul' => 'Romano',
                'genre' => 'Drama',
                'sutradara' => 'Hanung Bramantyo',
                'tahun_rilis' => 2024,
            ],
            [
                'gambar' => 'your name.jpg',
                'judul' => 'Your Name',
                'genre' => 'Animation',
                'sutradara' => 'Makoto Shinkai',
                'tahun_rilis' => 2016,
            ],
        ];

        foreach ($films as $film) {
            Film::updateOrCreate(['judul' => $film['judul']], $film);
        }
    }
}
