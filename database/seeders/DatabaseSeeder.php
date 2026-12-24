<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            InstructorSeeder::class,
            TrainingSeeder::class,
            TrainingScheduleSeeder::class,
            ParticipantSeeder::class,
            RegistrationSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
