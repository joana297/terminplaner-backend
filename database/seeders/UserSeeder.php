<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Appointment;
use Faker\Generator as Faker;
use DateInterval;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Faker $faker)
    {
        //$faker = new Faker();

        User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => true])
            ->state(['email' => 'admin@hof-university.de'])
            ->state(['password' => Hash::make('iamadmin')])
            ->create();


        $students = [];
        $profs = [];

        for ($i = 1; $i <= 10; $i++) {
            $profs = array_merge($profs, User::factory()
                ->count(1)
                ->state(['is_professor' => true])
                ->state(['is_admin' => false])
                ->state(['email' => "professor$i@hof-university.de"])
                ->state(['password' => Hash::make('iamprofessor')])
                ->hasTimeslots(10)
                ->hasNotifications(5)
                ->create()
                ->all());
        }

        for ($i = 1; $i <= 10; $i++) {
            $students = array_merge($students, User::factory()
                ->count(1)
                ->state(['is_professor' => false])
                ->state(['is_admin' => false])
                ->state(['email' => "student$i@hof-university.de"])
                ->state(['password' => Hash::make('iamstudent')])
                ->hasNotifications(5)
                ->create()
                ->all());
        }

        User::factory()
            ->count(1)
            ->state(['is_professor' => false])
            ->state(['is_admin' => false])
            ->state(['email' => "studentunverified@hof-university.de"])
            ->state(['password' => Hash::make('iamstudent')])
            ->state(['is_pending' => false])
            ->state(['email_verified_at' => null])
            ->hasNotifications(5)
            ->create();

        User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->state(['email' => "professorneedspasswordchange@hof-university.de"])
            ->state(['password' => Hash::make('iamprofessor')])
            ->state(['needs_password_change' => true])
            ->hasNotifications(5)
            ->create();

        $profs = array_merge($profs, User::factory()
            ->count(20)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()
            ->all());

        $students = array_merge($students, User::factory()
            ->count(20)
            ->state(['is_professor' => false])
            ->state(['is_admin' => false])
            ->hasNotifications(5)
            ->create()
            ->all());

        foreach($students as $s) {
            for($i = 0; $i < 2; $i++) {
                $prof = $profs[rand(0, count($profs) - 1)];
                $slots = $prof->timeslots()->get();
                $slot = $slots[rand(0, count($slots) - 1)];

                $a = new Appointment();
                $toclone = clone $slot->to;

                $toclone->sub(new DateInterval('PT0H15M'));

                $fromTime = rand($slot->from->getTimestamp(), $toclone->getTimestamp()); //$faker->dateTimeBetween($slot->from->getTimestamp(), $toclone->getTimestamp());
                $seconds = $fromTime % (60 * 5);
                $a->from = $fromTime + ((60 * 5) - $seconds);
                $a->to = clone $a->from;
                $a->to = $a->to->add(new DateInterval("PT0H10M"));


                //$a->from = $slot->from;
                //$a->to = $slot->to;
                $isaccepted = (bool) rand(0,1);
                if($isaccepted == false){
                    if((bool) rand(0,1)){
                        $a->rejection_reason = $faker->sentence();
                    }else{
                        $a->rejection_reason = null;
                    }
                }else{
                    $a->rejection_reason = null;
                }
                $a->is_accepted = $isaccepted;

                $a->timeslot_id = $slot->id;
                $s->appointments()->save($a);
                $slot->appointments()->save($a);
            }
        }
    }
}