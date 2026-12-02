<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Speeldatum;

class SpeeldatumsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Speeldatum::insert([
            [
                'voorstelling_id' => 1,
                'datum' => '2027-01-10',
                'begintijd' => '20:00:00',
                'uitverkocht' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 1,
                'datum' => '2027-01-17',
                'begintijd' => '20:00:00',
                'uitverkocht' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 2,
                'datum' => '2027-01-12',
                'begintijd' => '14:00:00',
                'uitverkocht' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 3,
                'datum' => '2027-01-15',
                'begintijd' => '19:30:00',
                'uitverkocht' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 4,
                'datum' => '2027-01-18',
                'begintijd' => '13:00:00',
                'uitverkocht' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 5,
                'datum' => '2027-01-20',
                'begintijd' => '20:00:00',
                'uitverkocht' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 6,
                'datum' => '2027-01-22',
                'begintijd' => '14:30:00',
                'uitverkocht' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 7,
                'datum' => '2027-01-25',
                'begintijd' => '20:15:00',
                'uitverkocht' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 8,
                'datum' => '2027-01-27',
                'begintijd' => '19:00:00',
                'uitverkocht' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 9,
                'datum' => '2027-01-29',
                'begintijd' => '20:00:00',
                'uitverkocht' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'voorstelling_id' => 10,
                'datum' => '2027-01-30',
                'begintijd' => '20:30:00',
                'uitverkocht' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
