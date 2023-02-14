<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use DateInterval;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Timeslot>
 */
class TimeslotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $from = fake()->dateTimeBetween("now", "+4 weeks");
        $seconds = $from->getTimestamp() % (60 * 5);
        $from->setTimestamp($from->getTimestamp() - $seconds);
        $time = new DateInterval("PT1H");
        $to = clone $from;
        $to->add($time);
        return [
            "from" => $from,
            "to" => $to,
            "room" => fake()->randomElements(['A', 'B', 'C', 'D'])[0] . fake()->randomNumber(3, false),
            #"category" => fake()->randomElements(["Bachelorarbeit", "Klausurbesprechung", fake()->sentence()])[0]
            "category" => fake()->randomElements(["Klausureinsicht", "Bachelorarbeit", "Masterarbeit", "Sonstige Themen"])[0]
        ];
    }
}
