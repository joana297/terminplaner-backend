<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Appointment;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $profs = User::factory()
            ->count(50)
            ->state(['is_professor' => true])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create();

        $students = User::factory()
            ->count(50)
            ->state(['is_professor' => false])
            ->hasNotifications(5)
            ->create();

        foreach($students as $s) {
            for($i = 0; $i < 2; $i++) {
                $prof = $profs[rand(0, count($students) - 1)];
                $slots = $prof->timeslots()->get();
                $slot = $slots[rand(0, count($slots) - 1)];

                $a = new Appointment();
                $a->from = $slot->from;
                $a->to = $slot->to;
                $a->is_accepted = true;
                $a->rejection_reason = null;
                $a->timeslot_id = $slot->id;
                $s->appointments()->save($a);
                $slot->appointments()->save($a);
            }
        }
    }
}
