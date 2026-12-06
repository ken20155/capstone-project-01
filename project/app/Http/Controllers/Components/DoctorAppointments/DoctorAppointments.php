<?php

namespace App\Http\Controllers\Components\DoctorAppointments;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Throwable;

class DoctorAppointments
{
    private $model;
    private $module;
    private $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();

        Helpers::getView('DoctorAppointments');

        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return [
            'js/Appointments/appointments'
        ];
    }

    private function getDoctorId()
    {
        return (int) ($this->session['user_id'] ?? 0);
    }

    public function defaultPage($params)
    {
        $data = [];
        $content = '';

        $params_url = Helpers::allr();

        if (!isset($params_url['page'])) {
            $content = view('pages.appointments')->render();
        }

        $data['body_content'] = $content;

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | APPOINTMENT SUMMARY
    |--------------------------------------------------------------------------
    */

    public function getSummary()
    {
        try {
            $doctor_id = $this->getDoctorId();

            if (!$doctor_id) {
                return [
                    'success' => false,
                    'msg' => 'Doctor session not found.'
                ];
            }

            $sql = "
                SELECT
                    COUNT(*) AS total,
                    SUM(status = 'Pending') AS pending,
                    SUM(status = 'Confirmed') AS confirmed,
                    SUM(status = 'Completed') AS completed,
                    SUM(status = 'Cancelled') AS cancelled,
                    SUM(status = 'Rejected') AS rejected,
                    SUM(status = 'No Show') AS no_show
                FROM tbl_appointments
                WHERE doctor_id = ?
            ";

            $summary = $this->model->getRow($sql, [$doctor_id]);

            return [
                'success' => true,
                'data' => [
                    'total' => (int) ($summary->total ?? 0),
                    'pending' => (int) ($summary->pending ?? 0),
                    'confirmed' => (int) ($summary->confirmed ?? 0),
                    'completed' => (int) ($summary->completed ?? 0),
                    'cancelled' => (int) ($summary->cancelled ?? 0),
                    'rejected' => (int) ($summary->rejected ?? 0),
                    'no_show' => (int) ($summary->no_show ?? 0)
                ]
            ];

        } catch (Throwable $e) {

            Log::error('Appointment Summary Error: ' . $e->getMessage());

            return [
                'success' => false,
                'msg' => 'Unable to load appointment summary.'
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET APPOINTMENTS FOR FULLCALENDAR
    |--------------------------------------------------------------------------
    */

    public function getAppointments()
    {
        try {
            $doctor_id = $this->getDoctorId();

            if (!$doctor_id) {
                return [
                    'success' => false,
                    'msg' => 'Doctor session not found.'
                ];
            }

            $post = Helpers::post();

            $start_date = $post['start_date'] ?? '';
            $end_date = $post['end_date'] ?? '';
            $status = $post['status'] ?? '';

            $sql = "
                SELECT
                    a.appointment_id,
                    a.appointment_number,
                    a.appointment_date,
                    a.start_time,
                    a.end_time,
                    a.status,
                    a.reason,

                    u.first_name AS parent_first_name,
                    u.middle_name AS parent_middle_name,
                    u.last_name AS parent_last_name,

                    c.first_name AS child_first_name,
                    c.middle_name AS child_middle_name,
                    c.last_name AS child_last_name

                FROM tbl_appointments a

                INNER JOIN tbl_users u
                    ON u.user_id = a.user_id

                INNER JOIN tbl_child_profiles c
                    ON c.child_id = a.child_id
                    AND c.user_id = a.user_id

                WHERE a.doctor_id = ?
            ";

            $params = [$doctor_id];

            if ($start_date !== '' && $end_date !== '') {

                if (!$this->isValidDateRange($start_date, $end_date)) {
                    return [
                        'success' => false,
                        'msg' => 'Invalid appointment date range.'
                    ];
                }

                $sql .= " AND a.appointment_date >= ? AND a.appointment_date < ?";

                $params[] = $start_date;
                $params[] = Carbon::parse($end_date)->addDay()->format('Y-m-d');
            }

            if ($status !== '') {

                $allowed_statuses = [
                    'Pending',
                    'Confirmed',
                    'Completed',
                    'Cancelled',
                    'Rejected',
                    'No Show'
                ];

                if (!in_array($status, $allowed_statuses, true)) {
                    return [
                        'success' => false,
                        'msg' => 'Invalid appointment status.'
                    ];
                }

                $sql .= " AND a.status = ?";
                $params[] = $status;
            }

            $sql .= "
                ORDER BY a.appointment_date ASC, a.start_time ASC
            ";

            $appointments = $this->model->getResults($sql, $params);

            $events = [];

            foreach (($appointments ?: []) as $appointment) {

                $child_name = trim(
                    $appointment->child_first_name . ' ' .
                    ($appointment->child_middle_name ?? '') . ' ' .
                    $appointment->child_last_name
                );

                $color = '#64748b';

                switch ($appointment->status) {
                    case 'Pending':
                        $color = '#f0ad4e';
                        break;

                    case 'Confirmed':
                        $color = '#16a36a';
                        break;

                    case 'Completed':
                        $color = '#1689d4';
                        break;

                    case 'Cancelled':
                        $color = '#dc3545';
                        break;

                    case 'Rejected':
                        $color = '#6c757d';
                        break;

                    case 'No Show':
                        $color = '#343a40';
                        break;
                }

                $events[] = [
                    'id' => $appointment->appointment_id,
                    'title' => $child_name,
                    'start' => $appointment->appointment_date . 'T' .
                        $appointment->start_time,
                    'end' => $appointment->appointment_date . 'T' .
                        $appointment->end_time,
                    'backgroundColor' => $color,
                    'borderColor' => $color,
                    'textColor' => '#ffffff',
                    'extendedProps' => [
                        'appointment_number' => $appointment->appointment_number,
                        'status' => $appointment->status,
                        'reason' => $appointment->reason
                    ]
                ];
            }

            return [
                'success' => true,
                'data' => $events
            ];

        } catch (Throwable $e) {

            Log::error('Get Appointments Error: ' . $e->getMessage());

            return [
                'success' => false,
                'msg' => 'Unable to load appointments.'
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET APPOINTMENT DETAILS
    |--------------------------------------------------------------------------
    */

    public function getAppointmentDetails()
    {
        try {
            $doctor_id = $this->getDoctorId();
            $post = Helpers::post();

            $appointment_id = (int) ($post['appointment_id'] ?? 0);

            if (!$doctor_id || $appointment_id <= 0) {
                return [
                    'success' => false,
                    'msg' => 'Invalid appointment request.'
                ];
            }

            $sql = "
                SELECT
                    a.*,

                    u.first_name AS parent_first_name,
                    u.middle_name AS parent_middle_name,
                    u.last_name AS parent_last_name,
                    u.email AS parent_email,

                    c.first_name AS child_first_name,
                    c.middle_name AS child_middle_name,
                    c.last_name AS child_last_name,
                    c.date_of_birth,
                    c.sex,
                    c.blood_type,
                    c.allergies,
                    c.medical_history

                FROM tbl_appointments a

                INNER JOIN tbl_users u
                    ON u.user_id = a.user_id

                INNER JOIN tbl_child_profiles c
                    ON c.child_id = a.child_id
                    AND c.user_id = a.user_id

                WHERE a.appointment_id = ?
                AND a.doctor_id = ?

                LIMIT 1
            ";

            $appointment = $this->model->getRow(
                $sql,
                [$appointment_id, $doctor_id]
            );

            if (!$appointment) {
                return [
                    'success' => false,
                    'msg' => 'Appointment not found.'
                ];
            }

            $appointment->parent_name = trim(
                $appointment->parent_first_name . ' ' .
                ($appointment->parent_middle_name ?? '') . ' ' .
                $appointment->parent_last_name
            );

            $appointment->child_name = trim(
                $appointment->child_first_name . ' ' .
                ($appointment->child_middle_name ?? '') . ' ' .
                $appointment->child_last_name
            );

            $appointment->age = Carbon::parse(
                $appointment->date_of_birth
            )->age;

            $appointment->start_time = Carbon::parse(
                $appointment->start_time
            )->format('g:i A');

            $appointment->end_time = Carbon::parse(
                $appointment->end_time
            )->format('g:i A');

            return [
                'success' => true,
                'data' => $appointment
            ];

        } catch (Throwable $e) {

            Log::error('Appointment Details Error: ' . $e->getMessage());

            return [
                'success' => false,
                'msg' => 'Unable to load appointment details.'
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE APPOINTMENT STATUS
    |--------------------------------------------------------------------------
    */

    public function updateAppointmentStatus()
    {
        try {
            $doctor_id = $this->getDoctorId();
            $post = Helpers::post();

            $appointment_id = (int) ($post['appointment_id'] ?? 0);
            $new_status = trim((string) ($post['status'] ?? ''));
            $remarks = trim((string) ($post['remarks'] ?? ''));

            if (!$doctor_id || $appointment_id <= 0) {
                return [
                    'success' => false,
                    'msg' => 'Invalid appointment request.'
                ];
            }

            $allowed_statuses = [
                'Confirmed',
                'Rejected',
                'Completed',
                'Cancelled',
                'No Show'
            ];

            if (!in_array($new_status, $allowed_statuses, true)) {
                return [
                    'success' => false,
                    'msg' => 'Invalid appointment status.'
                ];
            }

            if (mb_strlen($remarks) > 5000) {
                return [
                    'success' => false,
                    'msg' => 'Remarks are too long.'
                ];
            }

            DB::transaction(function () use (
                $doctor_id,
                $appointment_id,
                $new_status,
                $remarks
            ) {

                $appointment = DB::table('tbl_appointments')
                    ->where('appointment_id', $appointment_id)
                    ->where('doctor_id', $doctor_id)
                    ->lockForUpdate()
                    ->first();

                if (!$appointment) {
                    throw new \Exception('Appointment not found.');
                }

                $transitions = [
                    'Pending' => ['Confirmed', 'Rejected'],
                    'Confirmed' => [
                        'Completed',
                        'Cancelled',
                        'No Show'
                    ]
                ];

                $current_status = $appointment->status;

                if (
                    !isset($transitions[$current_status]) ||
                    !in_array(
                        $new_status,
                        $transitions[$current_status],
                        true
                    )
                ) {
                    throw new \Exception(
                        'This appointment status cannot be changed from ' .
                        $current_status . ' to ' . $new_status . '.'
                    );
                }

                $slot = DB::table('tbl_doctor_schedule_slots')
                    ->where('slot_id', $appointment->slot_id)
                    ->where('doctor_id', $doctor_id)
                    ->lockForUpdate()
                    ->first();

                if (!$slot) {
                    throw new \Exception(
                        'The associated appointment slot could not be found.'
                    );
                }

                if (
                    in_array($current_status, ['Pending', 'Confirmed'], true) &&
                    $slot->status !== 'Booked'
                ) {
                    throw new \Exception(
                        'The appointment slot is no longer marked as booked. Please verify the booking.'
                    );
                }

                $updated = DB::table('tbl_appointments')
                    ->where('appointment_id', $appointment_id)
                    ->where('doctor_id', $doctor_id)
                    ->where('status', $current_status)
                    ->update([
                        'status' => $new_status,
                        'remarks' => $remarks !== ''
                            ? $remarks
                            : $appointment->remarks,
                        'updated_at' => now()
                    ]);

                if (!$updated) {
                    throw new \Exception(
                        'Unable to update appointment. Please try again.'
                    );
                }

                // Rejected and Cancelled appointments release their slots.
                if (in_array($new_status, ['Rejected', 'Cancelled'], true)) {

                    $slot_updated = DB::table('tbl_doctor_schedule_slots')
                        ->where('slot_id', $appointment->slot_id)
                        ->where('doctor_id', $doctor_id)
                        ->where('status', 'Booked')
                        ->update([
                            'status' => 'Available',
                            'updated_at' => now()
                        ]);

                    if (!$slot_updated) {
                        throw new \Exception(
                            'Unable to release the appointment slot.'
                        );
                    }
                }
                $this->sendUserSMSUpdate($appointment,$remarks,$new_status);
            });

            return [
                'success' => true,
                'msg' => 'Appointment successfully updated to ' .
                    $new_status . '.'
            ];

        } catch (Throwable $e) {

            Log::warning(
                'Update Appointment Status Error: ' . $e->getMessage()
            );

            return [
                'success' => false,
                'msg' => $e->getMessage()
            ];
        }
    }
    private function sendUserSMSUpdate($appointment,$remarks,$new_status){
        $appointment_date = date('F d, Y', strtotime($appointment->appointment_date));
        $start_time = date('h:i A', strtotime($appointment->start_time));
        $end_time = date('h:i A', strtotime($appointment->end_time));

        $remarks = trim($remarks ?? '');
        $remarks_message = !empty($remarks) ? ' Remarks: ' . $remarks : '';
        $user = $this->model->getRow(
            'SELECT phone_number FROM tbl_users WHERE user_id = ?',
            [$appointment->user_id]
        );
        //dd($user->phone_number);
        switch (strtolower($new_status)) {
            case 'pending':
                $sms_msg = 'From ROA Medical - Your appointment ('.$appointment->appointment_number.') scheduled on ' .
                    $appointment_date . ' at ' . $start_time .
                    ' is currently pending confirmation.' .
                    $remarks_message . ' Thank you!';
                break;

            case 'confirmed':
                $sms_msg = 'From ROA Medical - Your appointment ('.$appointment->appointment_number.') scheduled on ' .
                    $appointment_date . ' from ' . $start_time . ' to ' . $end_time .
                    ' has been confirmed. We look forward to seeing you.' .
                    $remarks_message . ' Thank you!';
                break;

            case 'completed':
                $sms_msg = 'From ROA Medical - Your appointment ('.$appointment->appointment_number.') scheduled on ' .
                    $appointment_date . ' has been completed.' .
                    $remarks_message . ' Thank you for visiting us!';
                break;

            case 'cancelled':
                $sms_msg = 'From ROA Medical - Your appointment ('.$appointment->appointment_number.') scheduled on ' .
                    $appointment_date . ' at ' . $start_time .
                    ' has been cancelled.' .
                    $remarks_message . ' Please contact ROA Medical if you have any questions.';
                break;

            case 'rejected':
                $sms_msg = 'From ROA Medical - Unfortunately, your appointment ('.$appointment->appointment_number.') scheduled on ' .
                    $appointment_date . ' at ' . $start_time .
                    ' could not be approved.' .
                    $remarks_message . ' Please contact ROA Medical for assistance.';
                break;

            case 'no show':
            case 'noshow':
                $sms_msg = 'From ROA Medical - Our records indicate that you missed your appointment ('.$appointment->appointment_number.') scheduled on ' .
                    $appointment_date . ' at ' . $start_time .
                    '.' . $remarks_message .
                    ' Please contact ROA Medical if you wish to reschedule.';
                break;

            default:
                $sms_msg = 'From ROA Medical - Your appointment ('.$appointment->appointment_number.') status has been updated to ' .
                    $new_status . '.' . $remarks_message .
                    ' Please contact ROA Medical for more information.';
                break;
        }
        $sms = [
            'action' => '/sms_messages',
            'recipient' => $user->phone_number,
            'content' => $sms_msg
        ]; 
        $res = Helpers::smsSenderV3($sms);
        return $res;
    }
    /*
    |--------------------------------------------------------------------------
    | DATE VALIDATION
    |--------------------------------------------------------------------------
    */

    private function isValidDateRange($start_date, $end_date)
    {
        try {
            $start = Carbon::createFromFormat('Y-m-d', $start_date);
            $end = Carbon::createFromFormat('Y-m-d', $end_date);

            return $start &&
                $end &&
                $start->format('Y-m-d') === $start_date &&
                $end->format('Y-m-d') === $end_date &&
                !$end->lt($start);

        } catch (Throwable $e) {
            return false;
        }
    }
}
