<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\PrayerPage::query()->updateOrCreate(
            ['page_title' => 'Page 1'],
            [
                'page_title' => 'Page 1',
                'prayed_on' => '2026-12-02',
                'held_name' => 'Name you held 1',
                'private' => true,
                'minutes' => 3,
                'watch' => 'dawn',
                'words' => 'Notes for words on record 1.'
            ]
        );
        \App\Models\PrayerPage::query()->updateOrCreate(
            ['page_title' => 'Page 2'],
            [
                'page_title' => 'Page 2',
                'prayed_on' => '2026-12-03',
                'held_name' => 'Name you held 2',
                'private' => false,
                'minutes' => 7,
                'watch' => 'noon',
                'words' => 'Notes for words on record 2.'
            ]
        );
        \App\Models\PrayerPage::query()->updateOrCreate(
            ['page_title' => 'Page 3'],
            [
                'page_title' => 'Page 3',
                'prayed_on' => '2026-12-04',
                'held_name' => 'Name you held 3',
                'private' => true,
                'minutes' => 11,
                'watch' => 'dusk',
                'words' => 'Notes for words on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Prarthanalog Temple',
                'reach' => 'desk1@hindu-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Prarthanalog Temple',
                'reach' => 'desk2@hindu-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Prarthanalog Temple',
                'reach' => 'desk3@hindu-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
