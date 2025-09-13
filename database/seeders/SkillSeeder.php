<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $skills = [
            ['name' => 'Laravel'],
            ['name' => 'JavaScript'],
            ['name' => 'REST API'],
            ['name' => 'Python'],
            ['name' => 'CSS'],
            ['name' => 'HTML'],
            ['name' => 'PHP'],
            ['name' => 'SQL'],
            ['name' => 'Java'],
            ['name' => 'C++'],
            ['name' => 'C#'],
            ['name' => 'Ruby'],
            ['name' => 'Swift'],
            ['name' => 'Kotlin'],
            ['name' => 'Go'],
            ['name' => 'TypeScript'],
            ['name' => 'R'],
            ['name' => 'Objective-C'],
            ['name' => 'Perl'],
            ['name' => 'Scala'],
        ] ;

        DB::table('skills')->insert($skills) ;
    }
}
