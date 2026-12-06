<?php

namespace App\Http\Controllers\Components\DoctorConsultation;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Throwable;

class DoctorConsultation
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();

        Helpers::getView('DoctorConsultation');

        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return [
            'js/doctor-consultation'
        ];
    }

    private function doctorId()
    {
        if (
            (int) ($this->session['user_role'] ?? 0) !== 2 ||
            empty($this->session['user_id'])
        ) {
            return 0;
        }

        return (int) $this->session['user_id'];
    }

    private function jsonResponse($success, $msg, $data = [])
    {
        return response()->json([
            'success' => $success,
            'msg' => $msg,
            'data' => $data
        ]);
    }

    public function defaultPage($params)
    {
        if (!$this->doctorId()) {
            abort(403, 'Unauthorized access.');
        }

        $paramsUrl = Helpers::allr();
        $data = [];
        $content = '';

        if (!isset($paramsUrl['page'])) {

            $sql = "
                SELECT
                    a.appointment_id,
                    a.appointment_number,
                    a.appointment_date,
                    a.start_time,
                    a.end_time,
                    a.reason,
                    a.status AS appointment_status,

                    cp.child_id,
                    cp.first_name,
                    cp.middle_name,
                    cp.last_name,
                    cp.date_of_birth,
                    cp.sex,
                    cp.blood_type,

                    c.consultation_id,
                    c.status AS consultation_status

                FROM tbl_appointments a

                INNER JOIN tbl_child_profiles cp
                    ON cp.child_id = a.child_id

                LEFT JOIN tbl_consultations c
                    ON c.appointment_id = a.appointment_id

                WHERE a.doctor_id = ?
                    AND a.status IN ('Confirmed', 'Completed')
                    AND cp.status = 'Active'

                ORDER BY
                    a.appointment_date DESC,
                    a.start_time DESC
            ";

            $appointments = $this->model->getResults(
                $sql,
                [$this->doctorId()]
            );

            $services = $this->model->getResults("
                SELECT
                    services_id,
                    service_name,
                    category,
                    rate,
                    description
                FROM tbl_services
                WHERE deleted = 0
                ORDER BY category ASC, service_name ASC
            ");

            $data['appointments'] = $appointments ?: [];
            $data['services'] = $services ?: [];

            $content = view(
                'pages.doctor-consultation',
                $data
            )->render();
        }

        $data['body_content'] = $content;

        return $data;
    }

    /**
     * Get appointment, patient profile, medical record,
     * existing consultation, diagnoses, and services.
     */
    public function getConsultation()
    {
        $doctorId = $this->doctorId();

        if (!$doctorId) {
            return $this->jsonResponse(
                false,
                'Unauthorized access.'
            );
        }

        $post = Helpers::post();
        $appointmentId = (int) ($post['appointment_id'] ?? 0);

        if (!$appointmentId) {
            return $this->jsonResponse(
                false,
                'Invalid appointment selected.'
            );
        }

        $sql = "
            SELECT
                a.appointment_id,
                a.appointment_number,
                a.appointment_date,
                a.start_time,
                a.end_time,
                a.reason,
                a.status AS appointment_status,

                cp.child_id,
                cp.first_name,
                cp.middle_name,
                cp.last_name,
                cp.date_of_birth,
                TIMESTAMPDIFF(YEAR, cp.date_of_birth, CURDATE()) AS age,
                cp.sex,
                cp.blood_type,
                cp.allergies,
                cp.medical_history,

                u.fullname AS parent_name,
                u.email AS parent_email,
                u.phone_number AS parent_phone,

                pmr.family_medical_history,
                pmr.current_medications,
                pmr.additional_notes,

                c.consultation_id,
                c.consultation_date,
                c.chief_complaint,
                c.clinical_notes,
                c.assessment,
                c.treatment_plan,
                c.recommendations,
                c.follow_up_date,
                c.status AS consultation_status

            FROM tbl_appointments a

            INNER JOIN tbl_child_profiles cp
                ON cp.child_id = a.child_id

            LEFT JOIN tbl_users u
                ON u.user_id = cp.user_id

            LEFT JOIN tbl_patient_medical_records pmr
                ON pmr.child_id = cp.child_id

            LEFT JOIN tbl_consultations c
                ON c.appointment_id = a.appointment_id
                AND c.doctor_id = a.doctor_id

            WHERE a.appointment_id = ?
                AND a.doctor_id = ?
                AND a.status IN ('Confirmed', 'Completed')
                AND cp.status = 'Active'

            LIMIT 1
        ";

        $appointment = $this->model->getRow(
            $sql,
            [$appointmentId, $doctorId]
        );

        if (!$appointment) {
            return $this->jsonResponse(
                false,
                'Appointment not found or access denied.'
            );
        }

        $diagnoses = [];
        $consultationServices = [];

        if (!empty($appointment->consultation_id)) {

            $diagnoses = $this->model->getResults("
                SELECT
                    diagnosis_id,
                    diagnosis_name,
                    diagnosis_type,
                    remarks
                FROM tbl_consultation_diagnoses
                WHERE consultation_id = ?
                ORDER BY diagnosis_id ASC
            ", [$appointment->consultation_id]);

            $consultationServices = $this->model->getResults("
                SELECT
                    consultation_service_id,
                    services_id,
                    service_name,
                    rate,
                    quantity,
                    total_amount,
                    remarks,
                    status
                FROM tbl_consultation_services
                WHERE consultation_id = ?
                ORDER BY consultation_service_id ASC
            ", [$appointment->consultation_id]);
        }

        return $this->jsonResponse(
            true,
            'Consultation loaded successfully.',
            [
                'appointment' => $appointment,
                'diagnoses' => $diagnoses ?: [],
                'services' => $consultationServices ?: []
            ]
        );
    }

    /**
     * Save consultation as Draft or Completed.
     */
    public function saveConsultation()
    {
        $doctorId = $this->doctorId();

        if (!$doctorId) {
            return $this->jsonResponse(
                false,
                'Unauthorized access.'
            );
        }

        $post = Helpers::post();

        $appointmentId = (int) ($post['appointment_id'] ?? 0);
        $status = $post['status'] ?? 'Draft';

        $allowedStatuses = ['Draft', 'Completed'];

        if (!$appointmentId || !in_array($status, $allowedStatuses, true)) {
            return $this->jsonResponse(
                false,
                'Invalid consultation details.'
            );
        }

        $fields = [
            'chief_complaint' => trim((string) ($post['chief_complaint'] ?? '')),
            'clinical_notes' => trim((string) ($post['clinical_notes'] ?? '')),
            'assessment' => trim((string) ($post['assessment'] ?? '')),
            'treatment_plan' => trim((string) ($post['treatment_plan'] ?? '')),
            'recommendations' => trim((string) ($post['recommendations'] ?? '')),
            'follow_up_date' => trim((string) ($post['follow_up_date'] ?? ''))
        ];

        if ($status === 'Completed' && $fields['chief_complaint'] === '') {
            return $this->jsonResponse(
                false,
                'Please enter the chief complaint before completing the consultation.'
            );
        }

        foreach ($fields as $value) {
            if (mb_strlen($value) > 10000) {
                return $this->jsonResponse(
                    false,
                    'One of the consultation fields is too long.'
                );
            }
        }

        if (
            $fields['follow_up_date'] !== '' &&
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fields['follow_up_date'])
        ) {
            return $this->jsonResponse(
                false,
                'Invalid follow-up date.'
            );
        }

        $diagnoses = $post['diagnoses'] ?? [];
        $services = $post['services'] ?? [];

        if (!is_array($diagnoses) || !is_array($services)) {
            return $this->jsonResponse(
                false,
                'Invalid diagnosis or service data.'
            );
        }

        try {

            $consultationId = DB::transaction(function () use (
                $appointmentId,
                $doctorId,
                $status,
                $fields,
                $diagnoses,
                $services
            ) {

                // Verify appointment ownership and lock the row.
                $appointment = DB::table('tbl_appointments')
                    ->where('appointment_id', $appointmentId)
                    ->where('doctor_id', $doctorId)
                    ->whereIn('status', ['Confirmed', 'Completed'])
                    ->lockForUpdate()
                    ->first();

                if (!$appointment) {
                    throw new \Exception(
                        'Appointment not found or access denied.'
                    );
                }

                $existing = DB::table('tbl_consultations')
                    ->where('appointment_id', $appointmentId)
                    ->where('doctor_id', $doctorId)
                    ->lockForUpdate()
                    ->first();

                if ($existing && $existing->status === 'Completed') {
                    throw new \Exception(
                        'This consultation is already completed and can no longer be edited.'
                    );
                }

                $consultationData = [
                    'child_id' => $appointment->child_id,
                    'doctor_id' => $doctorId,
                    'chief_complaint' => $fields['chief_complaint'],
                    'clinical_notes' => $fields['clinical_notes'],
                    'assessment' => $fields['assessment'],
                    'treatment_plan' => $fields['treatment_plan'],
                    'recommendations' => $fields['recommendations'],
                    'follow_up_date' => $fields['follow_up_date'] ?: null,
                    'status' => $status,
                    'updated_at' => now()
                ];

                if ($existing) {

                    $consultationId = (int) $existing->consultation_id;

                    DB::table('tbl_consultations')
                        ->where('consultation_id', $consultationId)
                        ->update($consultationData);

                } else {

                    $consultationData['appointment_id'] = $appointmentId;
                    $consultationData['consultation_date'] = now();
                    $consultationData['created_at'] = now();

                    $consultationId = DB::table('tbl_consultations')
                        ->insertGetId($consultationData);
                }

                // Replace diagnoses for this consultation.
                DB::table('tbl_consultation_diagnoses')
                    ->where('consultation_id', $consultationId)
                    ->delete();

                foreach ($diagnoses as $diagnosis) {

                    $name = trim((string) ($diagnosis['diagnosis_name'] ?? ''));

                    if ($name === '') {
                        continue;
                    }

                    DB::table('tbl_consultation_diagnoses')->insert([
                        'consultation_id' => $consultationId,
                        'diagnosis_name' => mb_substr($name, 0, 255),
                        'diagnosis_type' => mb_substr(
                            trim((string) ($diagnosis['diagnosis_type'] ?? '')),
                            0,
                            100
                        ) ?: null,
                        'remarks' => trim((string) ($diagnosis['remarks'] ?? '')) ?: null,
                        'created_at' => now()
                    ]);
                }

                // Replace consultation services.
                DB::table('tbl_consultation_services')
                    ->where('consultation_id', $consultationId)
                    ->delete();

                foreach ($services as $service) {

                    $serviceId = (int) ($service['services_id'] ?? 0);
                    $quantity = (int) ($service['quantity'] ?? 1);
                    $serviceStatus = $service['status'] ?? 'Recommended';

                    if (!$serviceId) {
                        continue;
                    }

                    if ($quantity < 1 || $quantity > 1000) {
                        throw new \Exception(
                            'Service quantity must be between 1 and 1000.'
                        );
                    }

                    if (!in_array(
                        $serviceStatus,
                        ['Recommended', 'Requested'],
                        true
                    )) {
                        throw new \Exception(
                            'Invalid service status.'
                        );
                    }

                    // Always fetch the current service name and rate
                    // from the database. Never trust browser-submitted prices.
                    $masterService = DB::table('tbl_services')
                        ->where('services_id', $serviceId)
                        ->where('deleted', 0)
                        ->first();

                    if (!$masterService) {
                        throw new \Exception(
                            'One of the selected services is no longer available.'
                        );
                    }

                    $rate = (float) $masterService->rate;

                    DB::table('tbl_consultation_services')->insert([
                        'consultation_id' => $consultationId,
                        'services_id' => $serviceId,
                        'service_name' => $masterService->service_name,
                        'rate' => $rate,
                        'quantity' => $quantity,
                        'total_amount' => $rate * $quantity,
                        'remarks' => trim((string) ($service['remarks'] ?? '')) ?: null,
                        'status' => $serviceStatus,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                return $consultationId;
            });

            return $this->jsonResponse(
                true,
                $status === 'Completed'
                    ? 'Consultation completed successfully.'
                    : 'Consultation draft saved successfully.',
                [
                    'consultation_id' => $consultationId,
                    'status' => $status
                ]
            );

        } catch (Throwable $e) {

            \Log::error('Doctor consultation save failed', [
                'doctor_id' => $doctorId,
                'appointment_id' => $appointmentId,
                'error' => $e->getMessage()
            ]);

            return $this->jsonResponse(
                false,
                $e instanceof \Exception
                    ? $e->getMessage()
                    : 'Unable to save consultation. Please try again.'
            );
        }
    }
}
