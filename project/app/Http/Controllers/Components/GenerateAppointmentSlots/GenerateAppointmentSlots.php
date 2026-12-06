<?php

namespace App\Http\Controllers\Components\GenerateAppointmentSlots;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Throwable;

class GenerateAppointmentSlots
{
    protected $model;
    protected $module;
    protected $session;

    function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();

        Helpers::getView('GenerateAppointmentSlots');

        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return ['js/GenerateAppointmentSlots/generate-appointment-slots'];
    }

    public function defaultPage($params)
    {
        $params_url = Helpers::allr();
        $data = [];
        $content = '';

        if (!isset($params_url['page'])) {
            $content = $this->loadPage();
        }

        $data['body_content'] = $content;

        return $data;
    }

    /**
     * Get logged-in doctor's ID.
     *
     * IMPORTANT:
     * Change this key if your actual session uses a different name.
     */
    private function getDoctorId()
    {
        return $this->session['user_id'] ?? null;
    }

    /**
     * Load page.
     */
    private function loadPage()
    {
        $doctor_id = $this->getDoctorId();

        if (!$doctor_id) {
            return '';
        }

        return view(
            'pages.generate-appointment-slots'
        )->render();
    }

    /**
     * Load doctor's saved schedule information.
     */
    public function loadScheduleInfo()
    {
        try {
            $doctor_id = $this->getDoctorId();

            if (!$doctor_id) {
                return response()->json([
                    'success' => false,
                    'msg' => 'Doctor session not found.'
                ], 401);
            }

            $schedules = $this->model->getResults(
                "SELECT *
                 FROM tbl_doctor_schedules
                 WHERE doctor_id = ?
                 ORDER BY day_of_week ASC",
                [$doctor_id]
            );

            $breaks = $this->model->getResults(
                "SELECT break_start, break_end
                 FROM tbl_doctor_schedule_breaks
                 WHERE doctor_id = ?
                 ORDER BY break_start ASC",
                [$doctor_id]
            );

            $active_schedules = [];

            if ($schedules) {
                foreach ($schedules as $schedule) {
                    if ($schedule->status === 'Active') {
                        $active_schedules[] = $schedule;
                    }
                }
            }

            $day_names = [
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday',
                7 => 'Sunday'
            ];

            $working_days = [];
            $working_hours = [];

            $durations = [];

            foreach ($active_schedules as $schedule) {
                $working_days[] = $day_names[$schedule->day_of_week] ?? '';

                $working_hours[] =
                    Carbon::parse($schedule->start_time)->format('g:i A')
                    . ' - ' .
                    Carbon::parse($schedule->end_time)->format('g:i A');

                $durations[] = (int) $schedule->slot_duration;
            }

            $duration = count(array_unique($durations)) === 1
                ? $durations[0]
                : null;

            $settings = $this->model->getRow(
                "SELECT break_start, break_end
                 FROM tbl_doctor_schedule_settings
                 WHERE doctor_id = ?",
                [$doctor_id]
            );

            $is_active = count($active_schedules) > 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'working_days' => $working_days,
                    'working_hours' => array_values(array_unique($working_hours)),
                    'slot_duration' => $duration,
                    'breaks' => $breaks ?: [],
                    'schedule_status' => $is_active ? 'Active' : 'Inactive'
                ]
            ]);

        } catch (Throwable $e) {
            Log::error('Load Schedule Info Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'msg' => 'Unable to load schedule information.'
            ], 500);
        }
    }

    /**
     * Calculate slots for a date range.
     */
    private function calculateSlots($doctor_id, $start_date, $end_date)
    {
        $schedules = DB::table('tbl_doctor_schedules')
            ->where('doctor_id', $doctor_id)
            ->where('status', 'Active')
            ->get();

        if ($schedules->isEmpty()) {
            throw new \Exception(
                'You do not have an active working schedule. Please update Manage Schedule first.'
            );
        }

        $breaks = DB::table('tbl_doctor_schedule_breaks')
            ->where('doctor_id', $doctor_id)
            ->orderBy('break_start')
            ->get();

        // Use legacy single-break settings only if no multiple breaks exist.
        if ($breaks->isEmpty()) {
            $setting = DB::table('tbl_doctor_schedule_settings')
                ->where('doctor_id', $doctor_id)
                ->first();

            if (
                $setting &&
                $setting->break_start &&
                $setting->break_end
            ) {
                $breaks = collect([
                    (object) [
                        'break_start' => $setting->break_start,
                        'break_end' => $setting->break_end
                    ]
                ]);
            }
        }

        $schedule_by_day = [];

        foreach ($schedules as $schedule) {
            $schedule_by_day[$schedule->day_of_week][] = $schedule;
        }

        $generated = [];

        $date = Carbon::parse($start_date);
        $last_date = Carbon::parse($end_date);

        while ($date->lte($last_date)) {

            // ISO weekday: Monday = 1, Sunday = 7
            $day_of_week = (int) $date->dayOfWeekIso;

            if (isset($schedule_by_day[$day_of_week])) {

                foreach ($schedule_by_day[$day_of_week] as $schedule) {

                    $duration = (int) $schedule->slot_duration;

                    if ($duration <= 0) {
                        continue;
                    }

                    $start = Carbon::parse(
                        $date->format('Y-m-d') . ' ' . $schedule->start_time
                    );

                    $end = Carbon::parse(
                        $date->format('Y-m-d') . ' ' . $schedule->end_time
                    );

                    while ($start->copy()->addMinutes($duration)->lte($end)) {

                        $slot_start = $start->copy();

                        $slot_end = $start->copy()->addMinutes($duration);

                        $is_break = false;

                        foreach ($breaks as $break) {

                            $break_start = Carbon::parse(
                                $date->format('Y-m-d') . ' ' . $break->break_start
                            );

                            $break_end = Carbon::parse(
                                $date->format('Y-m-d') . ' ' . $break->break_end
                            );

                            // Check overlapping time ranges.
                            if (
                                $slot_start->lt($break_end) &&
                                $slot_end->gt($break_start)
                            ) {
                                $is_break = true;
                                break;
                            }
                        }

                        if (!$is_break) {
                            $generated[] = [
                                'schedule_id' => $schedule->schedule_id,
                                'doctor_id' => $doctor_id,
                                'appointment_date' => $date->format('Y-m-d'),
                                'start_time' => $slot_start->format('H:i:s'),
                                'end_time' => $slot_end->format('H:i:s'),
                                'status' => 'Available',
                                'created_at' => now(),
                                'updated_at' => now()
                            ];
                        }

                        $start->addMinutes($duration);
                    }
                }
            }

            $date->addDay();
        }

        return $generated;
    }

    /**
     * Preview estimated appointment slots.
     */
    public function previewSlots()
    {
        try {
            $doctor_id = $this->getDoctorId();
            $post = Helpers::post();

            if (!$doctor_id) {
                return response()->json([
                    'success' => false,
                    'msg' => 'Doctor session not found.'
                ], 401);
            }

            $start_date = $post['start_date'] ?? null;
            $end_date = $post['end_date'] ?? null;

            $this->validateDateRange($start_date, $end_date);

            $slots = $this->calculateSlots(
                $doctor_id,
                $start_date,
                $end_date
            );

            $existing = DB::table('tbl_doctor_schedule_slots')
                ->where('doctor_id', $doctor_id)
                ->whereBetween('appointment_date', [$start_date, $end_date])
                ->get(['appointment_date', 'start_time']);

            $existing_keys = [];

            foreach ($existing as $row) {
                $existing_keys[
                    $row->appointment_date . '|' . $row->start_time
                ] = true;
            }

            $new_count = 0;

            foreach ($slots as $slot) {
                $key = $slot['appointment_date'] . '|' . $slot['start_time'];

                if (!isset($existing_keys[$key])) {
                    $new_count++;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'total_slots' => count($slots),
                    'new_slots' => $new_count,
                    'existing_slots' => count($slots) - $new_count,
                    'start_date' => $start_date,
                    'end_date' => $end_date
                ]
            ]);

        } catch (Throwable $e) {
            Log::error('Preview Slots Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'msg' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Generate and save appointment slots.
     */
    public function generateSlots()
    {
        try {
            $doctor_id = $this->getDoctorId();
            $post = Helpers::post();

            if (!$doctor_id) {
                return response()->json([
                    'success' => false,
                    'msg' => 'Doctor session not found.'
                ], 401);
            }

            $start_date = $post['start_date'] ?? null;
            $end_date = $post['end_date'] ?? null;

            $this->validateDateRange($start_date, $end_date);

            $slots = $this->calculateSlots(
                $doctor_id,
                $start_date,
                $end_date
            );

            if (empty($slots)) {
                return response()->json([
                    'success' => false,
                    'msg' => 'No appointment slots found for the selected date range.'
                ]);
            }

            $inserted = 0;

            DB::transaction(function () use ($slots, &$inserted) {

                // Insert in batches.
                foreach (array_chunk($slots, 500) as $batch) {

                    $before = DB::table('tbl_doctor_schedule_slots')
                        ->count();

                    DB::table('tbl_doctor_schedule_slots')
                        ->insertOrIgnore($batch);

                    // Use affected rows from insertOrIgnore.
                    // For exact per-doctor counts, query after insertion below.
                }
            });

            // Count the slots now present in the selected date range.
            $existing_count = DB::table('tbl_doctor_schedule_slots')
                ->where('doctor_id', $doctor_id)
                ->whereBetween('appointment_date', [$start_date, $end_date])
                ->count();

            return response()->json([
                'success' => true,
                'msg' => 'Appointment slots generated successfully.',
                'data' => [
                    'total_slots' => $existing_count
                ]
            ]);

        } catch (Throwable $e) {
            Log::error('Generate Slots Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'msg' => 'Unable to generate appointment slots. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get appointment slot summary.
     */
    public function getSlotSummary()
    {
        try {
            $doctor_id = $this->getDoctorId();

            if (!$doctor_id) {
                return response()->json([
                    'success' => false,
                    'msg' => 'Doctor session not found.'
                ], 401);
            }

            $summary = DB::table('tbl_doctor_schedule_slots')
                ->where('doctor_id', $doctor_id)
                ->selectRaw("
                    COUNT(*) AS total_slots,
                    SUM(CASE WHEN status = 'Available' THEN 1 ELSE 0 END) AS available_slots,
                    SUM(CASE WHEN status = 'Booked' THEN 1 ELSE 0 END) AS booked_slots
                ")
                ->first();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_slots' => (int) ($summary->total_slots ?? 0),
                    'available_slots' => (int) ($summary->available_slots ?? 0),
                    'booked_slots' => (int) ($summary->booked_slots ?? 0)
                ]
            ]);

        } catch (Throwable $e) {
            Log::error('Slot Summary Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'msg' => 'Unable to load slot summary.'
            ], 500);
        }
    }

    /**
     * Validate date range.
     */
    private function validateDateRange($start_date, $end_date)
    {
        if (!$start_date || !$end_date) {
            throw new \Exception('Please select both start date and end date.');
        }

        try {
            $start = Carbon::createFromFormat('Y-m-d', $start_date);
            $end = Carbon::createFromFormat('Y-m-d', $end_date);
        } catch (Throwable $e) {
            throw new \Exception('Invalid date format.');
        }

        if (!$start || !$end || $start->format('Y-m-d') !== $start_date || $end->format('Y-m-d') !== $end_date) {
            throw new \Exception('Invalid date format.');
        }

        if ($end->lt($start)) {
            throw new \Exception('End date must not be earlier than start date.');
        }

        if ($start->lt(Carbon::today())) {
            throw new \Exception('Start date cannot be in the past.');
        }

        if ($start->diffInDays($end) > 90) {
            throw new \Exception('You can generate appointment slots for a maximum of 90 days at a time.');
        }
    }


/**
 * Get generated appointment slots.
 */
public function getGeneratedSlots()
{
    try {
        $doctor_id = $this->getDoctorId();

        if (!$doctor_id) {
            return response()->json([
                'success' => false,
                'msg' => 'Doctor session not found.'
            ], 401);
        }

        $post = Helpers::post();

        $query = DB::table('tbl_doctor_schedule_slots')
            ->where('doctor_id', $doctor_id);

        $start_date = $post['start_date'] ?? '';
        $end_date = $post['end_date'] ?? '';
        $status = $post['status'] ?? '';

        if ($start_date || $end_date) {

            if (!$start_date || !$end_date) {
                return response()->json([
                    'success' => false,
                    'msg' => 'Please select both start date and end date.'
                ], 422);
            }

            $this->validateDateRange($start_date, $end_date);

            $query->whereBetween(
                'appointment_date',
                [$start_date, $end_date]
            );
        }

        if ($status !== '') {
            if (!in_array($status, ['Available', 'Booked', 'Unavailable'], true)) {
                return response()->json([
                    'success' => false,
                    'msg' => 'Invalid slot status.'
                ], 422);
            }

            $query->where('status', $status);
        }

        $slots = $query
            ->orderBy('appointment_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->limit(500)
            ->get();

        $data = [];

        foreach ($slots as $slot) {

            $start = Carbon::parse($slot->start_time);
            $end = Carbon::parse($slot->end_time);

            $data[] = [
                'slot_id' => $slot->slot_id,
                'appointment_date' => $slot->appointment_date,
                'start_time' => $start->format('g:i A'),
                'end_time' => $end->format('g:i A'),
                'duration' => $start->diffInMinutes($end),
                'status' => $slot->status
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $data,
            'total' => count($data)
        ]);

    } catch (Throwable $e) {

        Log::error('Get Generated Slots Error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'msg' => 'Unable to load generated appointment slots.'
        ], 500);
    }
}

/**
 * Block or restore an appointment slot.
 */
public function updateSlotStatus()
{
    try {
        $doctor_id = $this->getDoctorId();
        $post = Helpers::post();

        if (!$doctor_id) {
            return response()->json([
                'success' => false,
                'msg' => 'Doctor session not found.'
            ], 401);
        }

        $slot_id = (int) ($post['slot_id'] ?? 0);
        $new_status = $post['status'] ?? '';

        if ($slot_id <= 0) {
            return response()->json([
                'success' => false,
                'msg' => 'Invalid appointment slot.'
            ], 422);
        }

        if (!in_array($new_status, ['Available', 'Unavailable'], true)) {
            return response()->json([
                'success' => false,
                'msg' => 'Invalid slot status.'
            ], 422);
        }

        $updated = DB::transaction(function () use (
            $doctor_id,
            $slot_id,
            $new_status
        ) {

            $slot = DB::table('tbl_doctor_schedule_slots')
                ->where('slot_id', $slot_id)
                ->where('doctor_id', $doctor_id)
                ->lockForUpdate()
                ->first();

            if (!$slot) {
                throw new \Exception(
                    'Appointment slot not found or you do not have permission to modify it.'
                );
            }

            if ($slot->status === 'Booked') {
                throw new \Exception(
                    'Booked appointment slots cannot be modified.'
                );
            }

            if ($slot->status === $new_status) {
                throw new \Exception(
                    'Appointment slot is already ' . strtolower($new_status) . '.'
                );
            }

            if (!in_array($slot->status, ['Available', 'Unavailable'], true)) {
                throw new \Exception('Invalid current slot status.');
            }

            return DB::table('tbl_doctor_schedule_slots')
                ->where('slot_id', $slot_id)
                ->where('doctor_id', $doctor_id)
                ->where('status', $slot->status)
                ->update([
                    'status' => $new_status,
                    'updated_at' => now()
                ]);
        });

        if (!$updated) {
            return response()->json([
                'success' => false,
                'msg' => 'Unable to update appointment slot. Please refresh and try again.'
            ]);
        }

        return response()->json([
            'success' => true,
            'msg' => $new_status === 'Unavailable'
                ? 'Appointment slot successfully blocked.'
                : 'Appointment slot successfully restored.'
        ]);

    } catch (Throwable $e) {

        Log::warning('Update Slot Status Error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'msg' => $e->getMessage()
        ], 422);
    }
}


}
