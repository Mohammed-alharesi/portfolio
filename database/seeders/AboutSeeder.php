<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\About;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        if (About::count() == 0) {
            About::create([
                'name' => 'mohammed',
                'job_title' => 'full-stack web developer',
                'bio' => 'i am a full-stack web developer',
            ]);
        }
    }
}
