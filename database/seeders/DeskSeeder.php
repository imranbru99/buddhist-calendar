<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\UposathaDay::query()->updateOrCreate(
            ['observance' => 'Observance 1'],
            [
                'observance' => 'Observance 1',
                'falls_on' => '2026-12-02',
                'tradition' => 'theravada',
                'gather' => true,
                'country' => 'Country note 1',
                'lunar_label' => 'Lunar label 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\UposathaDay::query()->updateOrCreate(
            ['observance' => 'Observance 2'],
            [
                'observance' => 'Observance 2',
                'falls_on' => '2026-12-03',
                'tradition' => 'mahayana',
                'gather' => false,
                'country' => 'Country note 2',
                'lunar_label' => 'Lunar label 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\UposathaDay::query()->updateOrCreate(
            ['observance' => 'Observance 3'],
            [
                'observance' => 'Observance 3',
                'falls_on' => '2026-12-04',
                'tradition' => 'vajrayana',
                'gather' => true,
                'country' => 'Country note 3',
                'lunar_label' => 'Lunar label 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Uposathadial Center',
                'reach' => 'desk1@buddhist-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Uposathadial Center',
                'reach' => 'desk2@buddhist-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Uposathadial Center',
                'reach' => 'desk3@buddhist-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
