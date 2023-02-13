<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Appointment;
use Faker\Generator as Faker;
use DateInterval;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Faker $faker)
    {
        User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => true])
            ->state(['email' => 'admin@hof-university.de'])
            ->state(['password' => Hash::make('iamadmin')])
            ->create();
    }
}