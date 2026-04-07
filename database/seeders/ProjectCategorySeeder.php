<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Web Dev', 'Desain Grafis', 'Video Editor', 'Digital Marketing', 'Penulisan Konten'];
        
        $projects = Project::all();
        
        foreach ($projects as $project) {
            $project->update([
                'category' => $categories[array_rand($categories)]
            ]);
        }
    }
}
