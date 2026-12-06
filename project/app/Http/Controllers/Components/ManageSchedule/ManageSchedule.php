<?php

namespace App\Http\Controllers\Components\ManageSchedule;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;

class ManageSchedule
{
    function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('ManageSchedule');
        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return [
            'js/sample'
        ];
    }

    public function defaultPage($params)
    {
        $data = [];
        $content = '';

        $params_url = Helpers::allr();

        if (!isset($params_url['page'])) {
            $content = $this->loadSchedule();
        }

        $data['body_content'] = $content;

        return $data;
    }



private function loadSchedule()
{
    $doctor_id = $this->session['user_id'];

    // Get doctor's weekly schedule
    $sql = "
        SELECT *
        FROM tbl_doctor_schedules
        WHERE doctor_id = ?
        ORDER BY day_of_week ASC
    ";

    $schedules = $this->model->getResults($sql, [$doctor_id]);

    // Normalize empty results into an empty array
    $schedules = $schedules ?: [];

    // Get doctor's schedule settings
    $sql = "
        SELECT *
        FROM tbl_doctor_schedule_settings
        WHERE doctor_id = ?
        LIMIT 1
    ";

    $settings = $this->model->getRow($sql, [$doctor_id]);

    // Normalize no settings into null
    $settings = $settings ?: null;

    // Get all doctor's break periods
    $sql = "
        SELECT *
        FROM tbl_doctor_schedule_breaks
        WHERE doctor_id = ?
        ORDER BY break_start ASC
    ";

    $breaks = $this->model->getResults($sql, [$doctor_id]);

    // Normalize empty breaks into an empty array
    $breaks = $breaks ?: [];

    $d['schedules'] = $schedules;
    $d['settings'] = $settings;
    $d['breaks'] = $breaks;

    return view('pages.manage-schedule', $d)->render();
}





        public function saveSchedule()
        {
            $post = Helpers::post();
            
            $doctor_id = $this->session['user_id'];

            $days = $post['days'] ?? [];
            $breaks = $post['breaks'] ?? [];
            $slot_duration = (int) ($post['slot_duration'] ?? 30);
            $schedule_status = $post['status'] ?? 'Active';

            $now = date(SQLDATETIME);

            // ==========================================
            // VALIDATION: GENERAL SETTINGS
            // ==========================================

            if (!in_array($slot_duration, [15, 30, 45, 60], true)) {
                return [
                    'success' => false,
                    'msg' => 'Invalid appointment duration.'
                ];
            }

            if (!in_array($schedule_status, ['Active', 'Inactive'], true)) {
                return [
                    'success' => false,
                    'msg' => 'Invalid schedule status.'
                ];
            }

            // ==========================================
            // VALIDATION: WEEKLY SCHEDULE
            // ==========================================


            $active_days = [];

            for ($day = 1; $day <= 7; $day++) {

                $day_data = $days[$day] ?? [];

                $enabled = isset($day_data['enabled']);

                if (!$enabled) {
                    continue;
                }

                $start = trim((string) ($day_data['start_time'] ?? ''));
                $end = trim((string) ($day_data['end_time'] ?? ''));

                // Accept HH:MM or HH:MM:SS
                $time_pattern = '/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/';

                if (
                    !preg_match($time_pattern, $start) ||
                    !preg_match($time_pattern, $end)
                ) {
                    return [
                        'success' => false,
                        'msg' => 'Invalid working time format for day ' . $day . '.'
                    ];
                }

                // Normalize to HH:MM
                $start = substr($start, 0, 5);
                $end = substr($end, 0, 5);

                if ($end <= $start) {
                    return [
                        'success' => false,
                        'msg' => 'End time must be later than start time for day ' . $day . '.'
                    ];
                }

                $active_days[$day] = [
                    'start_time' => $start,
                    'end_time' => $end
                ];
            }

            if (empty($active_days)) {
                return [
                    'success' => false,
                    'msg' => 'Please select at least one available day.'
                ];
            }


            // ==========================================
            // VALIDATION: BREAK PERIODS
            // ==========================================


            $validated_breaks = [];

            foreach ($breaks as $break) {

                $break_start = trim((string) ($break['start_time'] ?? ''));
                $break_end = trim((string) ($break['end_time'] ?? ''));

                $time_pattern = '/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/';

                if (
                    !preg_match($time_pattern, $break_start) ||
                    !preg_match($time_pattern, $break_end)
                ) {
                    return [
                        'success' => false,
                        'msg' => 'Please provide valid break start and end times.'
                    ];
                }

                $break_start = substr($break_start, 0, 5);
                $break_end = substr($break_end, 0, 5);

                if ($break_end <= $break_start) {
                    return [
                        'success' => false,
                        'msg' => 'Break end time must be later than break start time.'
                    ];
                }

                $validated_breaks[] = [
                    'break_start' => $break_start,
                    'break_end' => $break_end
                ];
            }


            // Sort breaks by start time
            usort($validated_breaks, function ($a, $b) {
                return strcmp($a['break_start'], $b['break_start']);
            });

            // Check overlapping breaks
            for ($i = 0; $i < count($validated_breaks); $i++) {

                if (
                    $i > 0 &&
                    $validated_breaks[$i]['break_start'] <
                    $validated_breaks[$i - 1]['break_end']
                ) {
                    return [
                        'success' => false,
                        'msg' => 'Break periods must not overlap.'
                    ];
                }

                // Each break must fit within every enabled day's working hours
                foreach ($active_days as $day_schedule) {

                    $start = $day_schedule['start_time'];
                    $end = $day_schedule['end_time'];

                    if (
                        $validated_breaks[$i]['break_start'] < $start ||
                        $validated_breaks[$i]['break_end'] > $end
                    ) {
                        return [
                            'success' => false,
                            'msg' => 'Break periods must be within the working hours of all available days.'
                        ];
                    }
                }
            }

            // ==========================================
            // DATABASE TRANSACTION
            // ==========================================

            try {

                \Illuminate\Support\Facades\DB::transaction(function () use (
                    $doctor_id,
                    $days,
                    $active_days,
                    $slot_duration,
                    $schedule_status,
                    $validated_breaks,
                    $now
                ) {

                    // ==========================================
                    // SAVE WEEKLY SCHEDULE
                    // ==========================================

                    for ($day = 1; $day <= 7; $day++) {

                        $where = [
                            [
                                'field' => 'doctor_id',
                                'value' => $doctor_id
                            ],
                            [
                                'field' => 'day_of_week',
                                'value' => $day
                            ]
                        ];

                        $existing = $this->model->getRow(
                            "SELECT schedule_id
                            FROM tbl_doctor_schedules
                            WHERE doctor_id = ?
                            AND day_of_week = ?
                            LIMIT 1",
                            [$doctor_id, $day]
                        );

                        if (isset($active_days[$day])) {

                            $data = [
                                'start_time' => $active_days[$day]['start_time'],
                                'end_time' => $active_days[$day]['end_time'],
                                'slot_duration' => $slot_duration,
                                'status' => $schedule_status,
                                'updated_at' => $now
                            ];

                            if ($existing) {

                                $this->model->updateWhere(
                                    'tbl_doctor_schedules',
                                    $where,
                                    $data
                                );

                            } else {

                                $data['doctor_id'] = $doctor_id;
                                $data['day_of_week'] = $day;
                                $data['created_at'] = $now;

                                $result = $this->model->insert(
                                    'tbl_doctor_schedules',
                                    $data
                                );

                                if (!$result['results']) {
                                    throw new \Exception('Failed to insert weekly schedule.');
                                }
                            }

                        } else {

                            // Mark disabled days as Inactive
                            if ($existing) {

                                $this->model->updateWhere(
                                    'tbl_doctor_schedules',
                                    $where,
                                    [
                                        'status' => 'Inactive',
                                        'updated_at' => $now
                                    ]
                                );
                            }
                        }
                    }

                    // ==========================================
                    // SAVE SCHEDULE SETTINGS
                    // ==========================================

                    $existing_settings = $this->model->getRow(
                        "SELECT setting_id
                        FROM tbl_doctor_schedule_settings
                        WHERE doctor_id = ?
                        LIMIT 1",
                        [$doctor_id]
                    );

                    // Legacy break columns are cleared.
                    // Multiple breaks are stored in the new table.
                    $settings_data = [
                        'break_start' => null,
                        'break_end' => null,
                        'updated_at' => $now
                    ];

                    if ($existing_settings) {

                        $where = [
                            [
                                'field' => 'doctor_id',
                                'value' => $doctor_id
                            ]
                        ];

                        $this->model->updateWhere(
                            'tbl_doctor_schedule_settings',
                            $where,
                            $settings_data
                        );

                    } else {

                        $settings_data['doctor_id'] = $doctor_id;
                        $settings_data['created_at'] = $now;

                        $result = $this->model->insert(
                            'tbl_doctor_schedule_settings',
                            $settings_data
                        );

                        if (!$result['results']) {
                            throw new \Exception('Failed to save schedule settings.');
                        }
                    }

                    // ==========================================
                    // REPLACE BREAK PERIODS
                    // ==========================================

                    // Remove previous break periods for this doctor
                    $this->model->deleteData(
                        'tbl_doctor_schedule_breaks',
                        [
                            'doctor_id' => $doctor_id
                        ]
                    );

                    // Insert current break periods
                    if (!empty($validated_breaks)) {

                        $break_data = [];

                        foreach ($validated_breaks as $break) {

                            $break_data[] = [
                                'doctor_id' => $doctor_id,
                                'break_start' => $break['break_start'],
                                'break_end' => $break['break_end'],
                                'created_at' => $now
                            ];
                        }

                        $this->model->batchInsert(
                            'tbl_doctor_schedule_breaks',
                            $break_data
                        );
                    }

                });

                return [
                    'success' => true,
                    'msg' => 'Doctor schedule successfully saved!'
                ];

            } catch (\Throwable $e) {

                \Illuminate\Support\Facades\Log::error(
                    'Manage Schedule Save Error: ' . $e->getMessage()
                );

                return [
                    'success' => false,
                    'msg' => 'Unable to save schedule. Please try again.'
                ];
            }
        }



}
