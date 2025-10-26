<?php

namespace Database\Seeders;

use App\Models\Login;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LoginSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        factory(User::class, 60)->create()->each(fn ($user) => $user->logins()
//            ->createMany(factory(Login::class, 500)->make()->toArray())
//        );
    }
}
