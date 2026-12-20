<?php

namespace App\Http\Controllers\Components\MyAppointments;

use App\Http\Controllers\Controller;
use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Agence104\LiveKit\AccessToken;
use Agence104\LiveKit\AccessTokenOptions;
use Agence104\LiveKit\VideoGrant;

class MyAppointments extends Controller
{
    protected $session;

    function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();

        Helpers::getView('MyAppointments');

        $this->session = Helpers::session()['session'];
    }

    // ==========================================
    // SESSION VALIDATION
    // ==========================================

    private function parentId()
    {
        return (int) ($this->session['user_id'] ?? 0);
    }

    private function isPatientParent()
    {
        return $this->parentId() > 0
            && ($this->session['user_role_desc'] ?? '') === 'PATIENT_PARENT'
            && (int) ($this->session['user_role'] ?? 0) === 3;
    }

    // ==========================================
    // JAVASCRIPT
    // ==========================================

    public static function js()
    {
        return [
            'js/myappointments'
        ];
    }

    // ==========================================
    // DEFAULT PAGE
    // ==========================================

    public function defaultPage($params)
    {
        if (!$this->isPatientParent()) {
            abort(403, 'Unauthorized access.');
        }

        $data = [];
        $content = '';

        $params_url = Helpers::allr();
        $d = [];

        if (!isset($params_url['page'])) {
            $content = view('pages.myappointments', $d)->render();
        }

        $data['body_content'] = $content;

        return $data;
    }

    // ==========================================
    // LOAD APPOINTMENTS
    // ==========================================

    public function getAppointments()
    {
        if (!$this->isPatientParent()) {
            return [
                'success' => false,
                'msg' => 'Unauthorized access.'
            ];
        }

        $post = Helpers::allr();

        $parent_id = $this->parentId();

        $sql = "
            SELECT
                a.appointment_id,
                a.appointment_number,
                a.appointment_date,
                a.start_time,
                a.end_time,
                a.status,
                a.reason,

                c.first_name AS child_first_name,
                c.middle_name AS child_middle_name,
                c.last_name AS child_last_name,

                d.first_name AS doctor_first_name,
                d.middle_name AS doctor_middle_name,
                d.last_name AS doctor_last_name,
                d.specialization

            FROM tbl_appointments a

            INNER JOIN tbl_child_profiles c
                ON c.child_id = a.child_id

            INNER JOIN tbl_users d
                ON d.user_id = a.doctor_id

            WHERE a.user_id = ?

            ORDER BY
                a.appointment_date DESC,
                a.start_time DESC
        ";

        $appointments = $this->model->getResults($sql, [$parent_id]);

        return [
            'success' => true,
            'data' => $appointments ?: []
        ];
    }

    // ==========================================
    // APPOINTMENT DETAILS
    // ==========================================

    public function getAppointmentDetails()
    {
        if (!$this->isPatientParent()) {
            return [
                'success' => false,
                'msg' => 'Unauthorized access.'
            ];
        }

        $post = Helpers::allr();

        $appointment_id = (int) ($post['appointment_id'] ?? 0);

        if ($appointment_id <= 0) {
            return [
                'success' => false,
                'msg' => 'Invalid appointment.'
            ];
        }

        $sql = "
            SELECT
                a.appointment_id,
                a.appointment_number,
                a.appointment_date,
                a.start_time,
                a.end_time,
                a.status,
                a.reason,
                a.remarks,

                c.first_name AS child_first_name,
                c.middle_name AS child_middle_name,
                c.last_name AS child_last_name,
                c.date_of_birth,
                c.sex,

                d.first_name AS doctor_first_name,
                d.middle_name AS doctor_middle_name,
                d.last_name AS doctor_last_name,
                d.specialization

            FROM tbl_appointments a

            INNER JOIN tbl_child_profiles c
                ON c.child_id = a.child_id

            INNER JOIN tbl_users d
                ON d.user_id = a.doctor_id

            WHERE a.appointment_id = ?
            AND a.user_id = ?

            LIMIT 1
        ";

        $appointment = $this->model->getRow(
            $sql,
            [
                $appointment_id,
                $this->parentId()
            ]
        );

        if (!$appointment) {
            return [
                'success' => false,
                'msg' => 'Appointment not found.'
            ];
        }

        $appointment->can_cancel = $this->canCancelAppointment($appointment);

        return [
            'success' => true,
            'data' => $appointment
        ];
    }

    // ==========================================
    // CHECK CANCELLATION ELIGIBILITY
    // ==========================================

    private function canCancelAppointment($appointment)
    {
        $appointment_datetime = Carbon::parse(
            $appointment->appointment_date . ' ' . $appointment->start_time
        );

        if (!$appointment_datetime->isFuture()) {
            return false;
        }

        // Pending appointments can be cancelled anytime
        // before the scheduled appointment.
        if ($appointment->status === 'Pending') {
            return true;
        }

        // Confirmed appointments require at least 24 hours.
        if ($appointment->status === 'Confirmed') {
            return now()->addHours(24)->lte($appointment_datetime);
        }

        return false;
    }

    // ==========================================
    // CANCEL APPOINTMENT
    // ==========================================

    public function cancelAppointment()
    {
        if (!$this->isPatientParent()) {
            return [
                'success' => false,
                'msg' => 'Unauthorized access.'
            ];
        }

        $post = Helpers::allr();

        $appointment_id = (int) ($post['appointment_id'] ?? 0);

        if ($appointment_id <= 0) {
            return [
                'success' => false,
                'msg' => 'Invalid appointment.'
            ];
        }

        try {

            $result = DB::transaction(function () use ($appointment_id) {

                // Retrieve and lock the appointment.
                $appointment = DB::table('tbl_appointments')
                    ->where('appointment_id', $appointment_id)
                    ->where('user_id', $this->parentId())
                    ->lockForUpdate()
                    ->first();

                if (!$appointment) {
                    return [
                        'success' => false,
                        'msg' => 'Appointment not found.'
                    ];
                }

                $appointment_datetime = Carbon::parse(
                    $appointment->appointment_date . ' ' . $appointment->start_time
                );

                if (!$appointment_datetime->isFuture()) {
                    return [
                        'success' => false,
                        'msg' => 'This appointment can no longer be cancelled because its scheduled time has passed.'
                    ];
                }

                // Validate appointment status.
                if ($appointment->status === 'Pending') {

                    // Pending appointments can be cancelled.

                } elseif ($appointment->status === 'Confirmed') {

                    if (!now()->addHours(24)->lte($appointment_datetime)) {
                        return [
                            'success' => false,
                            'msg' => 'Confirmed appointments must be cancelled at least 24 hours before the scheduled time.'
                        ];
                    }

                } else {

                    return [
                        'success' => false,
                        'msg' => 'This appointment is no longer eligible for cancellation.'
                    ];
                }

                // Update appointment status.
                DB::table('tbl_appointments')
                    ->where('appointment_id', $appointment_id)
                    ->where('user_id', $this->parentId())
                    ->update([
                        'status' => 'Cancelled',
                        'updated_at' => date(SQLDATETIME)
                    ]);

                // Release the booked slot.
                DB::table('tbl_doctor_schedule_slots')
                    ->where('slot_id', $appointment->slot_id)
                    ->where('status', 'Booked')
                    ->update([
                        'status' => 'Available',
                        'updated_at' => date(SQLDATETIME)
                    ]);

                return [
                    'success' => true,
                    'msg' => 'Appointment cancelled successfully.'
                ];

            });

            return $result;

        } catch (\Throwable $e) {

            Log::error(
                'My Appointments Cancellation Error: ' . $e->getMessage()
            );

            return [
                'success' => false,
                'msg' => 'Unable to cancel the appointment. Please try again.'
            ];
        }
    }


    // ==========================================
    // GENERATE PARENT VIDEO TOKEN
    // ==========================================

    public function generateParentVideoToken()
    {
        if (!$this->isPatientParent()) {
            return [
                'success' => false,
                'msg' => 'Unauthorized access.'
            ];
        }

        $post = Helpers::allr();
        $appointmentId = (int) ($post['appointment_id'] ?? 0);

        if ($appointmentId <= 0) {
            return [
                'success' => false,
                'msg' => 'Invalid appointment.'
            ];
        }

        try {

            // Verify that this appointment belongs to the logged-in parent.
            // Also retrieve the associated consultation and available video session.
            $record = DB::table('tbl_appointments as a')
                ->join('tbl_consultations as c', 'c.appointment_id', '=', 'a.appointment_id')
                ->join('tbl_consultation_video_sessions as vs', 'vs.consultation_id', '=', 'c.consultation_id')
                ->where('a.appointment_id', $appointmentId)
                ->where('a.user_id', $this->parentId())
                ->where('a.status', 'Confirmed')
                ->whereIn('vs.status', ['Waiting', 'Active'])
                ->where('c.status', 'Draft')
                ->orderByDesc('vs.video_session_id')
                ->select([
                    'a.appointment_id',
                    'c.consultation_id',
                    'c.doctor_id',
                    'vs.video_session_id',
                    'vs.room_name'
                ])
                ->first();

            if (!$record) {
                return [
                    'success' => false,
                    'msg' => 'The video consultation is not available yet. Please wait for your doctor to start the call.'
                ];
            }

            $livekitUrl = config('services.livekit.url');
            $livekitApiKey = config('services.livekit.api_key');
            $livekitApiSecret = config('services.livekit.api_secret');

            if (!$livekitUrl || !$livekitApiKey || !$livekitApiSecret) {
                Log::error('LiveKit configuration is incomplete.');
                return [
                    'success' => false,
                    'msg' => 'Video consultation is temporarily unavailable.'
                ];
            }

            $identity = 'parent-' . $this->parentId();

            $tokenOptions = (new AccessTokenOptions())
                ->setIdentity($identity)
                ->setName($this->session['fullname'] ?? 'Parent')
                ->setTtl(3600);

            $videoGrant = (new VideoGrant())
                ->setRoomJoin()
                ->setRoomName($record->room_name)
                ->setCanPublish(true)
                ->setCanSubscribe(true);

            $token = (new AccessToken(
                $livekitApiKey,
                $livekitApiSecret
            ))
                ->init($tokenOptions)
                ->setGrant($videoGrant)
                ->toJwt();

            return [
                'success' => true,
                'msg' => 'Video consultation is ready.',
                'data' => [
                    'video_session_id' => $record->video_session_id,
                    'consultation_id' => $record->consultation_id,
                    'room_name' => $record->room_name,
                    'server_url' => $livekitUrl,
                    'token' => $token,
                    'identity' => $identity,
                    'expires_in' => 3600
                ]
            ];

        } catch (\Throwable $e) {

            Log::error(
                'Parent LiveKit Token Error: ' . $e->getMessage()
            );

            return [
                'success' => false,
                'msg' => 'Unable to join the video consultation. Please try again.'
            ];
        }
    }


}
