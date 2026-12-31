<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\AttendanceDetail;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        self::importFromDataset();
    }

    /**
     * @return array{sessions: int, details: int}
     */
    public static function importFromDataset(?int $userId = null): array
    {
        $path = database_path('seeders/data/attendances.json');

        if (! is_file($path)) {
            return ['sessions' => 0, 'details' => 0];
        }

        $sessions = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($sessions)) {
            return ['sessions' => 0, 'details' => 0];
        }

        $resolvedUserId = $userId ?? User::query()->orderBy('id')->value('id');

        $staffMap = [];
        Staff::query()
            ->where('category', 'sanggar')
            ->get(['id', 'name'])
            ->each(function (Staff $staff) use (&$staffMap): void {
                $key = mb_strtolower(trim($staff->name));
                if (! isset($staffMap[$key])) {
                    $staffMap[$key] = $staff->id;
                }
            });

        $createdSessions = 0;
        $createdDetails = 0;
        $now = now();

        foreach ($sessions as $session) {
            $date = trim((string) ($session['date'] ?? ''));
            $className = trim((string) ($session['class_name'] ?? ''));
            $records = $session['records'] ?? [];

            if ($date === '' || $className === '' || ! is_array($records)) {
                continue;
            }

            $attendance = Attendance::query()->firstOrCreate(
                [
                    'date' => $date,
                    'class_name' => $className,
                ],
                [
                    'user_id' => $resolvedUserId,
                ],
            );

            if ($attendance->wasRecentlyCreated) {
                $createdSessions++;
            }

            if ($attendance->details()->exists()) {
                continue;
            }

            $batch = [];
            foreach ($records as $record) {
                $name = trim((string) ($record['name'] ?? ''));
                $status = ($record['status'] ?? '') === 'Hadir' ? 'Hadir' : 'Tidak Hadir';
                $staffId = $staffMap[mb_strtolower($name)] ?? null;

                if ($staffId === null) {
                    continue;
                }

                $batch[] = [
                    'attendance_id' => $attendance->id,
                    'member_registration_id' => null,
                    'staff_id' => $staffId,
                    'status' => $status,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if ($batch !== []) {
                foreach (array_chunk($batch, 500) as $chunk) {
                    AttendanceDetail::query()->insert($chunk);
                }
                $createdDetails += count($batch);
            }
        }

        return ['sessions' => $createdSessions, 'details' => $createdDetails];
    }
}
