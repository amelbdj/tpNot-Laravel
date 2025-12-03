<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'title' => 'Ma web app Laravel',
            'description' => 'Découvrez mon app Laravel',
            'technologie' => [
                'Laravel',
                'SQLite',
                'TailwindCSS'
            ]
        ]);

        Project::create([
            'title' => 'Mon site e-commerce',
            'description' => 'Un site e-commerce moderne',
            'technologie' => [
                'Laravel',
                'MySQL',
                'Vue.js'
            ]
        ]);

        Project::create([
            'title' => 'Portfolio React',
            'description' => 'Un portfolio moderne réalisé avec React',
            'technologie' => [
                'React',
                'TypeScript',
                'TailwindCSS'
            ]
        ]);
    }
}