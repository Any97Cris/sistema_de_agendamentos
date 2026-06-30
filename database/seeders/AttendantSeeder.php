<?php

namespace Database\Seeders;

use App\Enums\DayOfWeek;
use App\Enums\UserRole;
use App\Models\Availability;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AttendantSeeder extends Seeder
{
    public function run(): void
    {
        $maria = User::create([
            'name' => 'Maria Oliveira',
            'email' => 'maria@sistema.com',
            'password' => Hash::make('password123'),
            'role' => UserRole::Attendant,
        ]);

        foreach ([DayOfWeek::Monday, DayOfWeek::Wednesday, DayOfWeek::Friday] as $day) {
            Availability::create([
                'user_id' => $maria->id,
                'day_of_week' => $day->value,
                'start_time' => '08:00',
                'end_time' => '12:00',
                'active' => true,
            ]);
            Availability::create([
                'user_id' => $maria->id,
                'day_of_week' => $day->value,
                'start_time' => '13:00',
                'end_time' => '17:00',
                'active' => true,
            ]);
        }

        $joao = User::create([
            'name' => 'João Santos',
            'email' => 'joao@sistema.com',
            'password' => Hash::make('password123'),
            'role' => UserRole::Attendant,
        ]);

        foreach ([DayOfWeek::Tuesday, DayOfWeek::Thursday] as $day) {
            Availability::create([
                'user_id' => $joao->id,
                'day_of_week' => $day->value,
                'start_time' => '08:00',
                'end_time' => '12:00',
                'active' => true,
            ]);
            Availability::create([
                'user_id' => $joao->id,
                'day_of_week' => $day->value,
                'start_time' => '13:00',
                'end_time' => '18:00',
                'active' => true,
            ]);
        }

        Availability::create([
            'user_id' => $joao->id,
            'day_of_week' => DayOfWeek::Saturday->value,
            'start_time' => '09:00',
            'end_time' => '13:00',
            'active' => true,
        ]);
    }
}
