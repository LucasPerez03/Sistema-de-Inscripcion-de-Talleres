<?php

namespace Database\Seeders;

use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Database\Seeder;

class TallerSeeder extends Seeder
{
    public function run(): void
    {
        $docentes = Docente::all();

        Taller::factory()
            ->count(15)
            ->recycle($docentes)
            ->create();
    }
}