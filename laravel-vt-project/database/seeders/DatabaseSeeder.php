<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Location;
use App\Models\Organization;
use App\Models\Instructor;
use App\Models\Course;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Създаваме АДМИН потребител, с който да се логнеш
        // Паролата ще е 'password'
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), 
        ]);

        // 2. Създаваме Населени места
        $sofia = Location::create(['name' => 'София']);
        $plovdiv = Location::create(['name' => 'Пловдив']);
        $varna = Location::create(['name' => 'Варна']);

        // 3. Създаваме Организации
        $softuni = Organization::create(['name' => 'SoftUni']);
        $telerik = Organization::create(['name' => 'Telerik Academy']);
        $tu = Organization::create(['name' => 'Технически университет']);

        // 4. Създаваме Преподаватели
        $ivan = Instructor::create(['name' => 'Иван Иванов', 'email' => 'ivan@test.com']);
        $petar = Instructor::create(['name' => 'Петър Петров', 'email' => 'petar@test.com']);
        $maria = Instructor::create(['name' => 'Мария Георгиева', 'email' => 'maria@test.com']);

        // 5. Създаваме няколко примерни курса
        Course::create([
            'title' => 'Основи на PHP',
            'start_date' => '2024-10-15',
            'duration' => 40,
            'instructor_id' => $ivan->id,
            'organization_id' => $softuni->id,
            'location_id' => $sofia->id,
        ]);

        Course::create([
            'title' => 'Laravel за напреднали',
            'start_date' => '2024-11-01',
            'duration' => 60,
            'instructor_id' => $petar->id,
            'organization_id' => $softuni->id,
            'location_id' => $plovdiv->id,
        ]);

        Course::create([
            'title' => 'JavaScript Masterclass',
            'start_date' => '2024-09-20',
            'duration' => 50,
            'instructor_id' => $maria->id,
            'organization_id' => $telerik->id,
            'location_id' => $varna->id,
        ]);
    }
}