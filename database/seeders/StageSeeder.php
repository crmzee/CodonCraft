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
                'stage_name' => 'Replikasi DNA',
                'zone' => 'NUKLEUS',
                'description' => 'Pencocokan komplementer basa nitrogen A-T dan C-G serta koreksi distorsi mutasi.',
            ],
            [
                'stage_number' => 2,
                'stage_name' => 'Transkripsi',
                'zone' => 'NUKLEUS',
                'description' => 'Pembentukan Pre-mRNA dari DNA template dengan pengenalan substitusi basa Urasil (U).',
            ],
            [
                'stage_number' => 3,
                'stage_name' => 'RNA Splicing',
                'zone' => 'PORI_NUKLEUS',
                'description' => 'Pemotongan segmen Intron non-coding dan penyambungan Ekson sebelum melewati Pori Nukleus.',
            ],
            [
                'stage_number' => 4,
                'stage_name' => 'Translasi Protein',
                'zone' => 'SITOPLASMA',
                'description' => 'Pembacaan triplet Kodon pada Ribosom, pencocokan Antikodon tRNA, dan perangkaian Asam Amino.',
            ],
            [
                'stage_number' => 5,
                'stage_name' => 'Analisis Patologi Medis',
                'zone' => 'SITOPLASMA',
                'description' => 'Studi kasus klinis (Thalassemia, Anemia Sel Sabit) untuk menganalisis cacat splicing dan mutasi titik.',
            ],
        ];

        foreach ($stages as $stage) {
            Stage::create($stage);
        }
    }
}