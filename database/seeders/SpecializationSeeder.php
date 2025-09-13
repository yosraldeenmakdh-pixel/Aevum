<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specializations = [
            ['name' => 'IT'],
            ['name' => 'Design & Creative'],
            ['name' => 'Sales & Marketing'],
            ['name' => 'Writing & Translation'],
            ['name' => 'Customer Support'],
            ['name' => 'Finance & Accounting'],
            ['name' => 'Legal'],
            ['name' => 'Engineering & Architecture'],
            ['name' => 'Education & Training'],
            ['name' => 'HR & Recruiting'],
            ['name' => 'Administrative & Virtual Assistant'],
            ['name' => 'Healthcare & Medical'],
            ['name' => 'Data Science & Analytics'],
            ['name' => 'Project Management'],
            ['name' => 'Consulting'],
            ['name' => 'Media & Communications'],
            ['name' => 'Art & Illustration'],
            ['name' => 'Research'],
        ] ;

        DB::table('specializations')->insert($specializations) ;
    }
}
