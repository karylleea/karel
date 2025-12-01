<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\College;

class CollegeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['course' => 'Bachelor of Science in Computer Engineering', 'collegeName' => 'College of Computer Studies'],
            ['course' => 'Bachelor of Arts in English Literature', 'collegeName' => 'College of Arts and Sciences'],
            ['course' => 'Bachelor of Science in Business Administration', 'collegeName' => 'College of Business'],
            ['course' => 'Bachelor of Science in Information Technology', 'collegeName' => 'College of Computer Studies'],
        ];

        foreach ($data as $item) {
            College::create($item);
        }
    }
}
