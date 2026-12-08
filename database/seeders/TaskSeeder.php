<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::factory(20)->create()->each(function ($task) {
            $task->categories()->attach(
                Category::inRandomOrder()->limit(rand(1, 3))->pluck('id')
            );
        });
    }
}
