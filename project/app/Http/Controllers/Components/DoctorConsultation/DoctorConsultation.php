<?php

namespace App\Http\Controllers\Components\DoctorConsultation;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Throwable;
use Agence104\LiveKit\AccessToken;
use Agence104\LiveKit\AccessTokenOptions;
use Agence104\LiveKit\VideoGrant;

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
        $prescription = null;
        $prescriptionItems = [];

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

            $prescription = $this->model->getRow("
                SELECT
                    prescription_id,
                    consultation_id,
                    doctor_id,
                    prescription_date,
                    instructions
                FROM tbl_prescriptions
                WHERE consultation_id = ?
                    AND doctor_id = ?
                ORDER BY prescription_id DESC
                LIMIT 1
            ", [$appointment->consultation_id, $doctorId]);

            if ($prescription) {
                $prescriptionItems = $this->model->getResults("
                    SELECT
                        prescription_item_id,
                        medicine_name,
                        dosage,
                        frequency,
                        duration,
                        quantity,
                        instructions
                    FROM tbl_prescription_items
                    WHERE prescription_id = ?
                    ORDER BY prescription_item_id ASC
                ", [$prescription->prescription_id]);
            }
        }

        return $this->jsonResponse(
            true,
            'Consultation loaded successfully.',
            [
                'appointment' => $appointment,
                'diagnoses' => $diagnoses ?: [],
                'services' => $consultationServices ?: [],
                'prescription' => $prescription,
                'prescription_items' => $prescriptionItems ?: []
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

        $result = DB::transaction(function () use (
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

            // Prepare consultation data.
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

            // Insert or update consultation.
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

            // Replace consultation diagnoses.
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
                    'remarks' => trim(
                        (string) ($diagnosis['remarks'] ?? '')
                    ) ?: null,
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
                    ['Recommended', 'Requested', 'Completed'],
                    true
                )) {
                    throw new \Exception(
                        'Invalid service status.'
                    );
                }

                // Always fetch the current service name and rate
                // from the database.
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
                $totalAmount = round($rate * $quantity, 2);

                DB::table('tbl_consultation_services')->insert([
                    'consultation_id' => $consultationId,
                    'services_id' => $serviceId,
                    'service_name' => $masterService->service_name,
                    'rate' => $rate,
                    'quantity' => $quantity,
                    'total_amount' => $totalAmount,
                    'remarks' => trim(
                        (string) ($service['remarks'] ?? '')
                    ) ?: null,
                    'status' => $serviceStatus,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }


        // ==========================================
        // AUTOMATIC BILLING GENERATION
        // ==========================================

        $billingId = null;
    
        if ($status === 'Completed') {
            // Check whether an invoice already exists.
            $existingBilling = DB::table('tbl_billing')
                ->where('consultation_id', $consultationId)
                ->lockForUpdate()
                ->first();
              
            if (!$existingBilling) {
             
                // Retrieve Completed services only.
                $completedServices = DB::table('tbl_consultation_services')
                    ->where('consultation_id', $consultationId)
                    ->where('status', 'Requested')
                    ->get();

                if ($completedServices->isNotEmpty()) {

                    $subtotal = round(
                        $completedServices->sum(function ($service) {
                            return (float) $service->total_amount;
                        }),
                        2
                    );

                    // Create billing header.
                    $billingId = DB::table('tbl_billing')->insertGetId([
                        'child_id' => $appointment->child_id,
                        'consultation_id' => $consultationId,
                        'user_id' => $appointment->user_id,
                        'invoice_number' => 'TEMP-' . uniqid(),
                        'billing_date' => date('Y-m-d'),
                        'due_date' => null,
                        'subtotal' => $subtotal,
                        'discount_amount' => 0,
                        'total_amount' => $subtotal,
                        'status' => 'Unpaid',
                        'remarks' => 'Automatically generated from completed consultation.',
                        'created_by' => $doctorId,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                    // Generate invoice number.
                    $invoiceNumber = 'INV-' . date('Y') . '-' .
                        str_pad($billingId, 6, '0', STR_PAD_LEFT);

                    DB::table('tbl_billing')
                        ->where('billing_id', $billingId)
                        ->update([
                            'invoice_number' => $invoiceNumber,
                            'updated_at' => now()
                        ]);

                    // Insert invoice items.
                    foreach ($completedServices as $service) {

                        DB::table('tbl_billing_items')->insert([
                            'billing_id' => $billingId,
                            'consultation_service_id' => $service->consultation_service_id,
                            'description' => $service->service_name,
                            'quantity' => $service->quantity,
                            'unit_price' => $service->rate,
                            'amount' => $service->total_amount,
                            'created_at' => now()
                        ]);
                    }
                }

            } else {
                $billingId = $existingBilling->billing_id;
            }
            
            // Always complete the appointment,
            // whether or not billable services exist.
            DB::table('tbl_appointments')
                ->where('appointment_id', $appointmentId)
                ->where('doctor_id', $doctorId)
                ->update([
                    'status' => 'Completed'
                ]);
                DB::table('tbl_queues')
                ->where('appointment_id', $appointmentId)
                ->where('status', 'In Consultation')
                ->update([
                    'status' => 'Completed',
                    'completed_at' => now(),
                    'updated_at' => now(),
                    'updated_by' => $doctorId
                ]);
        }


            return [
                'consultation_id' => $consultationId,
                'billing_id' => $billingId
            ];

        });

        return $this->jsonResponse(
            true,
            $status === 'Completed'
                ? 'Consultation completed successfully.'
                : 'Consultation draft saved successfully.',
            [
                'consultation_id' => $result['consultation_id'],
                'billing_id' => $result['billing_id'],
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



    /**
     * Create or update the prescription attached to a doctor's consultation.
     * The prescription header is reused and its item rows are replaced atomically.
     */
    public function savePrescription()
    {
        $doctorId = $this->doctorId();

        if (!$doctorId) {
            return $this->jsonResponse(false, 'Unauthorized access.');
        }

        $post = Helpers::post();
        $consultationId = (int) ($post['consultation_id'] ?? 0);
        $instructions = trim((string) ($post['instructions'] ?? ''));
        $items = $post['items'] ?? [];

        if (!$consultationId || !is_array($items)) {
            return $this->jsonResponse(false, 'Invalid prescription details.');
        }

        if (mb_strlen($instructions) > 10000) {
            return $this->jsonResponse(false, 'Prescription instructions are too long.');
        }

        $cleanItems = [];

        foreach ($items as $item) {
            if (!is_array($item)) {
                return $this->jsonResponse(false, 'Invalid medicine entry.');
            }

            $medicine = trim((string) ($item['medicine_name'] ?? ''));
            $dosage = trim((string) ($item['dosage'] ?? ''));
            $frequency = trim((string) ($item['frequency'] ?? ''));
            $duration = trim((string) ($item['duration'] ?? ''));
            $quantity = trim((string) ($item['quantity'] ?? ''));
            $itemInstructions = trim((string) ($item['instructions'] ?? ''));

            // Ignore completely blank rows, but do not silently accept partial entries.
            if (
                $medicine === '' &&
                $dosage === '' &&
                $frequency === '' &&
                $duration === '' &&
                $quantity === '' &&
                $itemInstructions === ''
            ) {
                continue;
            }

            if ($medicine === '') {
                return $this->jsonResponse(false, 'Please enter a medicine name for every medicine row.');
            }

            if (
                mb_strlen($medicine) > 255 ||
                mb_strlen($dosage) > 100 ||
                mb_strlen($frequency) > 100 ||
                mb_strlen($duration) > 100 ||
                mb_strlen($quantity) > 100 ||
                mb_strlen($itemInstructions) > 10000
            ) {
                return $this->jsonResponse(false, 'One of the medicine fields exceeds its allowed length.');
            }

            $cleanItems[] = [
                'medicine_name' => $medicine,
                'dosage' => $dosage ?: null,
                'frequency' => $frequency ?: null,
                'duration' => $duration ?: null,
                'quantity' => $quantity ?: null,
                'instructions' => $itemInstructions ?: null
            ];
        }

        if (!$cleanItems) {
            return $this->jsonResponse(false, 'Add at least one medicine before saving the prescription.');
        }

        if (count($cleanItems) > 50) {
            return $this->jsonResponse(false, 'A prescription can contain up to 50 medicine entries.');
        }

        try {
            $prescriptionId = DB::transaction(function () use (
                $consultationId,
                $doctorId,
                $instructions,
                $cleanItems
            ) {
                $consultation = DB::table('tbl_consultations')
                    ->where('consultation_id', $consultationId)
                    ->where('doctor_id', $doctorId)
                    ->lockForUpdate()
                    ->first();

                if (!$consultation) {
                    throw new \Exception('Consultation not found or access denied.');
                }

                $existing = DB::table('tbl_prescriptions')
                    ->where('consultation_id', $consultationId)
                    ->where('doctor_id', $doctorId)
                    ->orderByDesc('prescription_id')
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    $prescriptionId = (int) $existing->prescription_id;

                    DB::table('tbl_prescriptions')
                        ->where('prescription_id', $prescriptionId)
                        ->where('doctor_id', $doctorId)
                        ->update([
                            'prescription_date' => now(),
                            'instructions' => $instructions ?: null,
                            'updated_at' => now()
                        ]);

                    DB::table('tbl_prescription_items')
                        ->where('prescription_id', $prescriptionId)
                        ->delete();
                } else {
                    $prescriptionId = DB::table('tbl_prescriptions')->insertGetId([
                        'consultation_id' => $consultationId,
                        'doctor_id' => $doctorId,
                        'prescription_date' => now(),
                        'instructions' => $instructions ?: null,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                foreach ($cleanItems as $item) {
                    DB::table('tbl_prescription_items')->insert([
                        'prescription_id' => $prescriptionId,
                        'medicine_name' => $item['medicine_name'],
                        'dosage' => $item['dosage'],
                        'frequency' => $item['frequency'],
                        'duration' => $item['duration'],
                        'quantity' => $item['quantity'],
                        'instructions' => $item['instructions'],
                        'created_at' => now()
                    ]);
                }

                return $prescriptionId;
            });

            return $this->jsonResponse(
                true,
                'Prescription saved successfully.',
                ['prescription_id' => $prescriptionId]
            );

        } catch (Throwable $e) {
            \Log::error('Doctor prescription save failed', [
                'doctor_id' => $doctorId,
                'consultation_id' => $consultationId,
                'error' => $e->getMessage()
            ]);

            return $this->jsonResponse(
                false,
                $e instanceof \Exception
                    ? $e->getMessage()
                    : 'Unable to save prescription. Please try again.'
            );
        }
    }


    /**
     * Generate a secure LiveKit token for the assigned doctor.
     */
    public function generateVideoToken()
    {
        $doctorId = $this->doctorId();

        if (!$doctorId) {
            return $this->jsonResponse(false, 'Unauthorized access.');
        }

        $post = Helpers::post();
        $consultationId = (int) ($post['consultation_id'] ?? 0);

        if (!$consultationId) {
            return $this->jsonResponse(false, 'Invalid consultation.');
        }

        // try {

            // Verify that this consultation belongs to the logged-in doctor.
            $consultation = DB::table('tbl_consultations as c')
                ->join('tbl_appointments as a', 'a.appointment_id', '=', 'c.appointment_id')
                ->where('c.consultation_id', $consultationId)
                ->where('c.doctor_id', $doctorId)
                ->where('a.doctor_id', $doctorId)
                ->where('a.status', 'Confirmed')
                ->where('c.status', 'Draft')
                ->select(
                    'c.consultation_id',
                    'c.doctor_id',
                    'a.appointment_id'
                )
                ->first();

            if (!$consultation) {
                return $this->jsonResponse(
                    false,
                    'Consultation not found or video call is not available.'
                );
            }

            // Create or reuse a waiting/active video session.
            $videoSession = DB::transaction(function () use (
                $consultationId,
                $doctorId
            ) {

                $session = DB::table('tbl_consultation_video_sessions')
                    ->where('consultation_id', $consultationId)
                    ->whereIn('status', ['Waiting', 'Active'])
                    ->orderByDesc('video_session_id')
                    ->lockForUpdate()
                    ->first();

                if ($session) {
                    return $session;
                }

                $roomName = 'checkup-' . $consultationId . '-' .
                    bin2hex(random_bytes(12));

                $sessionId = DB::table('tbl_consultation_video_sessions')
                    ->insertGetId([
                        'consultation_id' => $consultationId,
                        'room_name' => $roomName,
                        'status' => 'Waiting',
                        'created_by' => $doctorId,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                return DB::table('tbl_consultation_video_sessions')
                    ->where('video_session_id', $sessionId)
                    ->first();
            });

            if (!$videoSession) {
                return $this->jsonResponse(
                    false,
                    'Unable to create video session.'
                );
            }

            
            // Generate the doctor's LiveKit access token.
            $identity = 'doctor-' . $doctorId;

            $tokenOptions = (new AccessTokenOptions())
                ->setIdentity($identity)
                ->setName($this->session['fullname'] ?? 'Doctor')
                ->setTtl(3600);

            $videoGrant = (new VideoGrant())
                ->setRoomJoin()
                ->setRoomName($videoSession->room_name)
                ->setCanPublish(true)
                ->setCanSubscribe(true);

            $token = (new AccessToken(
                config('services.livekit.api_key'),
                config('services.livekit.api_secret')
            ))
                ->init($tokenOptions)
                ->setGrant($videoGrant)
                ->toJwt();

            return $this->jsonResponse(
                true,
                'Video call token generated successfully.',
                [
                    'video_session_id' => $videoSession->video_session_id,
                    'consultation_id' => $consultationId,
                    'room_name' => $videoSession->room_name,
                    'server_url' => config('services.livekit.url'),
                    'token' => $token,
                    'identity' => $identity,
                    'expires_in' => 3600
                ]
            );


        // } catch (Throwable $e) {

        //     \Log::error('LiveKit token generation failed', [
        //         'doctor_id' => $doctorId,
        //         'consultation_id' => $consultationId,
        //         'error' => $e->getMessage()
        //     ]);

        //     return $this->jsonResponse(
        //         false,
        //         'Unable to generate video call token. Please try again.'
        //     );
        // }
    }


}
