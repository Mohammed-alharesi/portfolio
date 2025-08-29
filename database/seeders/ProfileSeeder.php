<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (Profile::count() == 0) {
            Profile::create([
                'name' => 'mohammed',
                'job_title' => 'fullstack',
                'bio' => 'i am fullstack web developer',
                'year_experience' => 0,
                'technical_skills' => 0,
                'complete_projects' => 0,
                'satisfy_client' => 0,
            ]);
        }
    }
}
