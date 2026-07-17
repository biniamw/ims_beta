<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Seeds sample check-in/check-out rows into attendance_logs for every Active
 * employee, covering today plus the previous 6 days, so there's always
 * recent attendance data to look at (e.g. the Therapist Timing panel on the
 * Booking > Assignment tab).
 *
 * PunchType: 1 = Check In, 0 = Check Out.
 *
 * Run on demand with: php artisan db:seed --class=AttendanceLogSeeder
 */
class AttendanceLogSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('attendance_logs') || !Schema::hasTable('employees')) {
            return;
        }

        $employees = DB::table('employees')
            ->where(function ($query) {
                $query->whereRaw('LOWER(Status) = ?', ['active']);
            })
            ->get(['id']);

        if ($employees->isEmpty()) {
            return;
        }

        $now = now();
        // Matches the app's own "today" (attendanceDateFromRequest() in
        // booking.php) — the server runs on UTC, so Carbon::today() alone
        // can land on the wrong calendar day whenever it's already past
        // midnight in Addis Ababa but not yet in UTC (or vice versa).
        $today = Carbon::now('Africa/Addis_Ababa')->startOfDay();

        for ($daysAgo = 0; $daysAgo < 7; $daysAgo++) {
            $date = $today->copy()->subDays($daysAgo)->toDateString();

            foreach ($employees as $employee) {
                $checkInTime = sprintf('%02d:%02d:00', rand(7, 9), rand(0, 59));
                $checkOutTime = sprintf('%02d:%02d:00', rand(16, 18), rand(0, 59));

                DB::table('attendance_logs')->updateOrInsert(
                    [
                        'employees_id' => $employee->id,
                        'Date' => $date,
                        'PunchType' => 1, // Check In
                    ],
                    [
                        'timetables_id' => 1,
                        'Time' => $checkInTime,
                        'AttType' => 0,
                        'offshiftstatus' => 0,
                        'is_in_range' => 1,
                        'CreatedBy' => 'Seeder',
                        'CreatedDate' => $now->toDateTimeString(),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );

                DB::table('attendance_logs')->updateOrInsert(
                    [
                        'employees_id' => $employee->id,
                        'Date' => $date,
                        'PunchType' => 0, // Check Out
                    ],
                    [
                        'timetables_id' => 1,
                        'Time' => $checkOutTime,
                        'AttType' => 0,
                        'offshiftstatus' => 0,
                        'is_in_range' => 1,
                        'CreatedBy' => 'Seeder',
                        'CreatedDate' => $now->toDateTimeString(),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
