<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class NonomanSeeder extends Seeder
{
    /**
     * Seed Data Nonoman (anggota sanggar) from the deduplicated Excel dataset.
     */
    public function run(): void
    {
        $path = database_path('seeders/data/nonoman.json');

        if (! is_file($path)) {
            $this->command?->warn("Nonoman dataset not found at {$path}.");

            return;
        }

        $items = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($items)) {
            return;
        }

        foreach ($items as $item) {
            $name = trim((string) ($item['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $classGroup = trim((string) ($item['class_group'] ?? ''));
            $school = trim((string) ($item['school'] ?? ''));

            $positionId = $classGroup !== '' ? "Anggota {$classGroup}" : 'Anggota Sanggar';
            $positionEn = $classGroup !== '' ? "Studio Member · {$classGroup}" : 'Studio Member';

            if ($school !== '') {
                $positionId .= " · {$school}";
                $positionEn .= " ({$school})";
            }

            $existing = Staff::query()->where('name', $name)->first();

            if ($existing !== null) {
                if ($existing->category !== 'sanggar') {
                    continue;
                }

                $existing->update([
                    'class_name' => $classGroup !== '' ? $classGroup : $existing->class_name,
                    'school' => $school !== '' ? $school : $existing->school,
                    'position' => $positionId,
                    'position_en' => $positionEn,
                ]);

                continue;
            }

            Staff::query()->create([
                'name' => $name,
                'class_name' => $classGroup !== '' ? $classGroup : null,
                'school' => $school !== '' ? $school : null,
                'position' => $positionId,
                'position_en' => $positionEn,
                'category' => 'sanggar',
            ]);
        }
    }
}
