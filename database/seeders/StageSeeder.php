<?php

namespace Database\Seeders;

use App\Models\Stage;
use Illuminate\Database\Seeder;

class StageSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            [
                'stage_number' => 1,
                'zone' => 'Nukleus',
                'stage_name' => 'Replikasi DNA',
                'description' => 'Memilih enzim Helikase untuk membuka ritsleting untai ganda DNA sebelum proses penyalinan.',
            ],
            [
                'stage_number' => 2,
                'zone' => 'Nukleus',
                'stage_name' => 'Transkripsi',
                'description' => 'Merakit urutan 3 basa mRNA (AUG) dari cetakan untai DNA 3\'-TAC-5\'.',
            ],
            [
                'stage_number' => 3,
                'zone' => 'Nukleus',
                'stage_name' => 'RNA Splicing',
                'description' => 'Menyunting pra-mRNA dengan membuang segmen Intron A dan Intron B agar tersisa ekson matang.',
            ],
            [
                'stage_number' => 4,
                'zone' => 'Ribosom',
                'stage_name' => 'Translasi',
                'description' => 'Memasangkan antikodon tRNA (3\'-UAC-5\') dan asam amino awal Metionin (Met) di ribosom.',
            ],
            [
                'stage_number' => 5,
                'zone' => 'Sitoplasma',
                'stage_name' => 'Pelipatan Protein',
                'description' => 'Mengurutkan tahap pelipatan struktur protein secara berurutan dari Primer, Sekunder, Tersier, hingga Kuartener.',
            ],
        ];

        foreach ($stages as$stage) {
            Stage::updateOrCreate(
                ['stage_number' => $stage['stage_number']],$stage
            );
        }
    }
}