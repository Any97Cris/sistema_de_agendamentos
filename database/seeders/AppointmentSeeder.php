<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $maria = User::where('email', 'maria@sistema.com')->firstOrFail();
        $joao  = User::where('email', 'joao@sistema.com')->firstOrFail();

        // Maria available Mon/Wed/Fri — compute next instances from now
        $mariaSlots = [
            $this->nextWeekday(Carbon::MONDAY, 9),
            $this->nextWeekday(Carbon::MONDAY, 10),
            $this->nextWeekday(Carbon::WEDNESDAY, 9),
            $this->nextWeekday(Carbon::FRIDAY, 9),
            $this->nextWeekday(Carbon::FRIDAY, 14),
        ];

        foreach ($mariaSlots as $slot) {
            Appointment::create([
                'attendant_id' => $maria->id,
                'client_name' => fake()->name(),
                'client_email' => fake()->safeEmail(),
                'scheduled_at' => $slot,
                'status' => 'scheduled',
            ]);
        }

        // João available Tue/Thu/Sat
        $joaoSlots = [
            $this->nextWeekday(Carbon::TUESDAY, 8),
            $this->nextWeekday(Carbon::TUESDAY, 9),
            $this->nextWeekday(Carbon::THURSDAY, 9),
            $this->nextWeekday(Carbon::THURSDAY, 14),
            $this->nextWeekday(Carbon::SATURDAY, 10),
        ];

        foreach ($joaoSlots as $slot) {
            Appointment::create([
                'attendant_id' => $joao->id,
                'client_name' => fake()->name(),
                'client_email' => fake()->safeEmail(),
                'scheduled_at' => $slot,
                'status' => 'scheduled',
            ]);
        }
    }

    private function nextWeekday(int $weekday, int $hour): Carbon
    {
        $date = Carbon::now()->startOfDay();

        // advance to the requested weekday (Carbon::MONDAY = 1 ... SUNDAY = 0)
        while ($date->dayOfWeek !== $weekday) {
            $date->addDay();
        }

        return $date->setHour($hour)->setMinute(0)->setSecond(0);
    }
}
