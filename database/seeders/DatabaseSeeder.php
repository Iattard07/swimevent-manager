<?php

namespace Database\Seeders;

use App\Models\Registration;
use App\Models\SwimEvent;
use App\Models\Swimmer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Swimmer::exists() || SwimEvent::exists()) {
            $this->command->info('Demo data skipped. The tables already contain records.');
            return;
        }

        DB::transaction(function () {
            $mia = Swimmer::create([
                'first_name' => 'Mia', 'last_name' => 'Borg', 'age' => 19,
                'level' => 'Competitive', 'email' => 'mia@example.com'
            ]);
            $luca = Swimmer::create([
                'first_name' => 'Luca', 'last_name' => 'Vella', 'age' => 21,
                'level' => 'Advanced', 'email' => 'luca@example.com'
            ]);
            Swimmer::create([
                'first_name' => 'Ella', 'last_name' => 'Camilleri', 'age' => 23,
                'level' => 'Intermediate', 'email' => 'ella@example.com'
            ]);

            $sprint = SwimEvent::create([
                'title' => 'Sprint Gala', 'event_date' => today()->addDays(3),
                'start_time' => '10:00', 'location' => 'National Pool', 'capacity' => 2,
                'description' => '50 m and 100 m races. Warm up 20 minutes before the first race.'
            ]);
            $relay = SwimEvent::create([
                'title' => 'Relay Night', 'event_date' => today()->addDays(7),
                'start_time' => '18:00', 'location' => 'Exiles Pool', 'capacity' => 1,
                'description' => 'Selection for the last leg of the club relay team.'
            ]);
            SwimEvent::create([
                'title' => 'Freestyle Clinic', 'event_date' => today()->addDays(12),
                'start_time' => '09:30', 'location' => 'Cottonera Pool', 'capacity' => 12,
                'description' => 'Practise breathing, turns and starts with a coach.'
            ]);

            Registration::create([
                'swimmer_id' => $mia->id, 'swim_event_id' => $sprint->id, 'notes' => '50 m freestyle'
            ]);
            Registration::create([
                'swimmer_id' => $luca->id, 'swim_event_id' => $relay->id, 'notes' => 'Anchor leg'
            ]);
        });
    }
}
