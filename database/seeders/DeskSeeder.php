<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\PujaList::query()->updateOrCreate(
            ['puja_name' => 'Puja 1'],
            [
                'puja_name' => 'Puja 1',
                'offered_on' => '2026-12-02',
                'thali_items' => 'Thali 1',
                'leader_name' => 'Leader 1',
                'sankalpa' => true,
                'home' => true,
                'steps' => 'Notes for steps on record 1.'
            ]
        );
        \App\Models\PujaList::query()->updateOrCreate(
            ['puja_name' => 'Puja 2'],
            [
                'puja_name' => 'Puja 2',
                'offered_on' => '2026-12-03',
                'thali_items' => 'Thali 2',
                'leader_name' => 'Leader 2',
                'sankalpa' => false,
                'home' => false,
                'steps' => 'Notes for steps on record 2.'
            ]
        );
        \App\Models\PujaList::query()->updateOrCreate(
            ['puja_name' => 'Puja 3'],
            [
                'puja_name' => 'Puja 3',
                'offered_on' => '2026-12-04',
                'thali_items' => 'Thali 3',
                'leader_name' => 'Leader 3',
                'sankalpa' => true,
                'home' => true,
                'steps' => 'Notes for steps on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Pujalist Temple',
                'reach' => 'desk1@puja-checklist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Pujalist Temple',
                'reach' => 'desk2@puja-checklist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Pujalist Temple',
                'reach' => 'desk3@puja-checklist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
