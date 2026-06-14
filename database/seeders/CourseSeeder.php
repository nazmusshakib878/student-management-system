<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 10টি ডামি কোর্স ইনসার্ট করা হচ্ছে
        Course::factory(10)->create();
    }
}
