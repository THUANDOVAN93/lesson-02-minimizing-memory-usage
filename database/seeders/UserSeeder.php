<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Feature;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::factory(250)->create();

        Feature::factory(60)->create()->each(function ($feature) use ($users) {
            $commentsCount = rand(1, 50);

            Comment::factory($commentsCount)
                ->sequence(fn() => ['user_id' => $users->random()->id])
                ->create(['feature_id' => $feature->id]);
        });
    }
}
