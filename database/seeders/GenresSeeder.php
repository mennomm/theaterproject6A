<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::insert([
            [
                'genre' => 'Cabaret',
                'beschrijving' => 'Een theatervorm waarin humor, satire, muziek en persoonlijke verhalen worden gecombineerd om het publiek te vermaken en soms aan het denken te zetten.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'genre' => 'Toneel',
                'beschrijving' => 'Een theatervoorstelling waarin acteurs een verhaal tot leven brengen door middel van dialogen, personages en spel.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'genre' => 'Muziektheater',
                'beschrijving' => 'Een theatervorm waarin muziek, zang, acteren en soms dans samenkomen om een verhaal te vertellen.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'genre' => 'Jeugdvoorstellingen',
                'beschrijving' => 'Theatervoorstellingen speciaal gemaakt voor kinderen en jongeren, met verhalen en thema’s die aansluiten bij hun belevingswereld.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'genre' => 'Dans',
                'beschrijving' => 'Een podiumkunst waarbij beweging, ritme en expressie worden gebruikt om emoties, verhalen en ideeën over te brengen.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
