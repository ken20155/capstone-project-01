<?php

namespace App\Http\Controllers\Components\Dashboard;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;

class Dashboard
{
    function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('Dashboard');
        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return [];
    }

    public function defaultPage($params)
    {
        $data = [];
        $session = $this->session;
        $content = '';

        if ($session['user_role'] == 1) {
            header("Location: admin-dashboard");
            exit();
            // $content = $this->dasboardAdmin();
        }

        if ($session['user_role'] == 2) {
            $content = $this->dasboardDoctor();
        }

        if ($session['user_role'] == 3) {
            $content = $this->dasboardPetientParent();
        }

        if ($session['user_role'] == 4) {
            header("Location: clinic-staff");
            exit();
        }

        if ($session['user_role'] == 5) {
            header("Location: live-monitor");
            exit();
        }

        $data['body_content'] = $content;

        return $data;
    }

    private function dasboardAdmin()
    {
        $d['test'] = '';

        return view('dashboard-view.admin', $d)->render();
    }

    private function dasboardDoctor()
    {
        $doctor_id = $this->session['user_id'];

        // =========================================
        // DOCTOR INFORMATION
        // =========================================

        $sql = "
            SELECT
                fullname,
                first_name,
                last_name,
                specialization,
                credentials
            FROM tbl_users
            WHERE user_id = ?
              AND user_role = 2
              AND deleted = 0
            LIMIT 1
        ";

        $doctor = $this->model->getRow($sql, [$doctor_id]);

        // =========================================
        // DASHBOARD STATISTICS
        // =========================================

        $sql = "
            SELECT
                COALESCE(SUM(
                    CASE
                        WHEN appointment_date = CURDATE()
                         AND status NOT IN ('Cancelled', 'Rejected')
                        THEN 1 ELSE 0
                    END
                ), 0) AS todays_appointments,

                COALESCE(SUM(
                    CASE
                        WHEN status = 'Pending'
                        THEN 1 ELSE 0
                    END
                ), 0) AS pending_bookings,

                COALESCE(SUM(
                    CASE
                        WHEN status = 'Completed'
                         AND YEAR(appointment_date) = YEAR(CURDATE())
                         AND MONTH(appointment_date) = MONTH(CURDATE())
                        THEN 1 ELSE 0
                    END
                ), 0) AS completed_this_month,

                COALESCE(SUM(
                    CASE
                        WHEN status = 'Cancelled'
                         AND YEAR(appointment_date) = YEAR(CURDATE())
                         AND MONTH(appointment_date) = MONTH(CURDATE())
                        THEN 1 ELSE 0
                    END
                ), 0) AS cancelled_this_month

            FROM tbl_appointments
            WHERE doctor_id = ?
        ";

        $stats = $this->model->getRow($sql, [$doctor_id]);

        // =========================================
        // NEW / PENDING BOOKINGS
        // =========================================

        $sql = "
            SELECT
                a.appointment_id,
                a.appointment_number,
                a.appointment_date,
                a.start_time,
                a.end_time,
                a.reason,
                a.status,
                c.child_id,
                c.first_name,
                c.middle_name,
                c.last_name,
                c.date_of_birth,
                c.sex
            FROM tbl_appointments a
            INNER JOIN tbl_child_profiles c
                ON c.child_id = a.child_id
            WHERE a.doctor_id = ?
              AND a.status = 'Pending'
              AND a.appointment_date >= CURDATE()
            ORDER BY
                a.appointment_date ASC,
                a.start_time ASC
            LIMIT 5
        ";

        $pending_appointments = $this->model->getResults(
            $sql,
            [$doctor_id]
        ) ?: [];

        // =========================================
        // UPCOMING CONFIRMED APPOINTMENTS
        // =========================================

        $sql = "
            SELECT
                a.appointment_id,
                a.appointment_number,
                a.appointment_date,
                a.start_time,
                a.end_time,
                a.reason,
                a.status,
                c.child_id,
                c.first_name,
                c.middle_name,
                c.last_name
            FROM tbl_appointments a
            INNER JOIN tbl_child_profiles c
                ON c.child_id = a.child_id
            WHERE a.doctor_id = ?
              AND a.status = 'Confirmed'
              AND a.appointment_date >= CURDATE()
            ORDER BY
                a.appointment_date ASC,
                a.start_time ASC
            LIMIT 5
        ";

        $upcoming_appointments = $this->model->getResults(
            $sql,
            [$doctor_id]
        ) ?: [];

        // =========================================
        // DOCTOR WEEKLY SCHEDULE
        // =========================================

        $sql = "
            SELECT
                schedule_id,
                day_of_week,
                start_time,
                end_time,
                slot_duration,
                status
            FROM tbl_doctor_schedules
            WHERE doctor_id = ?
            ORDER BY FIELD(
                day_of_week,
                'Monday',
                'Tuesday',
                'Wednesday',
                'Thursday',
                'Friday',
                'Saturday',
                'Sunday'
            )
        ";

        $schedules = $this->model->getResults(
            $sql,
            [$doctor_id]
        ) ?: [];

        // =========================================
        // VIEW DATA
        // =========================================

        $d['doctor'] = $doctor ?: null;

        $d['stats'] = [
            'todays_appointments' => $stats->todays_appointments ?? 0,
            'pending_bookings' => $stats->pending_bookings ?? 0,
            'completed_this_month' => $stats->completed_this_month ?? 0,
            'cancelled_this_month' => $stats->cancelled_this_month ?? 0
        ];

        $d['pending_appointments'] = $pending_appointments;
        $d['upcoming_appointments'] = $upcoming_appointments;
        $d['schedules'] = $schedules;

        return view('dashboard-view.doctor', $d)->render();
    }

    private function dasboardPetientParent()
    {
        $d['test'] = '';

        return view('dashboard-view.patientparent', $d)->render();
    }
}
