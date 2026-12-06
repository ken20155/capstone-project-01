<?php

namespace App\Http\Controllers\Components\PatientMedicalRecords;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;

class PatientMedicalRecords
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();

        Helpers::getView('PatientMedicalRecords');

        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return [
            // No JS file needed for the initial patient list.
        ];
    }

    public function defaultPage($params)
    {
        $data = [];
        $content = '';

        $params_url = Helpers::allr();

        if (!isset($params_url['page'])) {

            // Doctor-only access
            if (
                (int) ($this->session['user_role'] ?? 0) !== 2 ||
                empty($this->session['user_id'])
            ) {
                abort(403, 'Unauthorized access.');
            }

            $doctor_id = (int) $this->session['user_id'];

            $sql = "
                SELECT
                    cp.child_id,
                    cp.user_id,
                    cp.first_name,
                    cp.middle_name,
                    cp.last_name,
                    cp.date_of_birth,
                    cp.sex,
                    cp.blood_type,
                    cp.allergies,
                    cp.medical_history,
                    cp.status AS patient_status,

                    u.fullname AS parent_name,

                    pmr.medical_record_id,
                    pmr.family_medical_history,
                    pmr.current_medications,
                    pmr.additional_notes,

                    MAX(a.appointment_date) AS last_appointment

                FROM tbl_child_profiles cp

                INNER JOIN tbl_appointments a
                    ON a.child_id = cp.child_id
                    AND a.doctor_id = ?

                LEFT JOIN tbl_users u
                    ON u.user_id = cp.user_id

                LEFT JOIN tbl_patient_medical_records pmr
                    ON pmr.child_id = cp.child_id

                WHERE cp.status = 'Active'

                GROUP BY
                    cp.child_id,
                    cp.user_id,
                    cp.first_name,
                    cp.middle_name,
                    cp.last_name,
                    cp.date_of_birth,
                    cp.sex,
                    cp.blood_type,
                    cp.allergies,
                    cp.medical_history,
                    cp.status,
                    u.fullname,
                    pmr.medical_record_id,
                    pmr.family_medical_history,
                    pmr.current_medications,
                    pmr.additional_notes

                ORDER BY cp.first_name ASC
            ";

            $patients = $this->model->getResults($sql, [$doctor_id]);

            $data['patients'] = $patients ?: [];

            $content = view(
                'pages.patient-medical-records',
                $data
            )->render();
        }

        $data['body_content'] = $content;

        return $data;
    }

    public function getPatientRecord()
    {
        $doctor_id = (int) ($this->session['user_id'] ?? 0);

        if (
            (int) ($this->session['user_role'] ?? 0) !== 2 ||
            !$doctor_id
        ) {
            return [
                'success' => false,
                'msg' => 'Unauthorized access.'
            ];
        }

        $post = Helpers::post();
        $child_id = (int) ($post['child_id'] ?? 0);

        if (!$child_id) {
            return [
                'success' => false,
                'msg' => 'Invalid patient selected.'
            ];
        }

        $sql = "
            SELECT
                cp.child_id,
                cp.user_id,
                cp.first_name,
                cp.middle_name,
                cp.last_name,
                cp.date_of_birth,
                TIMESTAMPDIFF(YEAR, cp.date_of_birth, CURDATE()) AS age,
                cp.sex,
                cp.blood_type,
                cp.allergies,
                cp.medical_history,
                cp.status AS patient_status,

                u.fullname AS parent_name,
                u.email AS parent_email,
                u.phone_number AS parent_phone,

                pmr.medical_record_id,
                pmr.family_medical_history,
                pmr.current_medications,
                pmr.additional_notes,
                pmr.created_at AS record_created_at,
                pmr.updated_at AS record_updated_at

            FROM tbl_child_profiles cp

            LEFT JOIN tbl_users u
                ON u.user_id = cp.user_id

            LEFT JOIN tbl_patient_medical_records pmr
                ON pmr.child_id = cp.child_id

            WHERE cp.child_id = ?
            AND cp.status = 'Active'

            AND EXISTS (
                SELECT 1
                FROM tbl_appointments a
                WHERE a.child_id = cp.child_id
                    AND a.doctor_id = ?
            )

            LIMIT 1
        ";

        $patient = $this->model->getRow(
            $sql,
            [$child_id, $doctor_id]
        );

        if (!$patient) {
            return [
                'success' => false,
                'msg' => 'Patient record not found or access denied.'
            ];
        }

        return [
            'success' => true,
            'data' => $patient
        ];
    }

    public function getPrintablePatientRecord()
    {
        $doctorId = (int) ($this->session['user_id'] ?? 0);

        if (
            (int) ($this->session['user_role'] ?? 0) !== 2 ||
            !$doctorId
        ) {
            return response()->json([
                'success' => false,
                'msg' => 'Unauthorized access.'
            ], 403);
        }

        $post = Helpers::post();
        $childId = (int) ($post['child_id'] ?? 0);

        if (!$childId) {
            return response()->json([
                'success' => false,
                'msg' => 'Invalid patient selected.'
            ]);
        }

        // Verify that this patient has an appointment assigned to this doctor.
        $patient = $this->model->getRow("
            SELECT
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
                cp.status AS patient_status,

                u.fullname AS parent_name,
                u.email AS parent_email,
                u.phone_number AS parent_phone,

                pmr.family_medical_history,
                pmr.current_medications,
                pmr.additional_notes,
                pmr.created_at AS record_created_at,
                pmr.updated_at AS record_updated_at

            FROM tbl_child_profiles cp

            LEFT JOIN tbl_users u
                ON u.user_id = cp.user_id

            LEFT JOIN tbl_patient_medical_records pmr
                ON pmr.child_id = cp.child_id

            WHERE cp.child_id = ?
                AND cp.status = 'Active'
                AND EXISTS (
                    SELECT 1
                    FROM tbl_appointments a
                    WHERE a.child_id = cp.child_id
                        AND a.doctor_id = ?
                )
            LIMIT 1
        ", [$childId, $doctorId]);

        if (!$patient) {
            return response()->json([
                'success' => false,
                'msg' => 'Patient record not found or access denied.'
            ]);
        }

        // Doctor information
        $doctor = $this->model->getRow("
            SELECT
                fullname,
                specialization,
                credentials
            FROM tbl_users
            WHERE user_id = ?
                AND user_role = 2
            LIMIT 1
        ", [$doctorId]);

        // Only completed consultations are included in the report.
        $consultations = $this->model->getResults("
            SELECT
                c.consultation_id,
                c.consultation_date,
                c.chief_complaint,
                c.clinical_notes,
                c.assessment,
                c.treatment_plan,
                c.recommendations,
                c.follow_up_date,
                c.status,

                a.appointment_number,
                a.appointment_date

            FROM tbl_consultations c

            INNER JOIN tbl_appointments a
                ON a.appointment_id = c.appointment_id

            WHERE c.child_id = ?
                AND c.doctor_id = ?
                AND c.status = 'Completed'

            ORDER BY c.consultation_date DESC
        ", [$childId, $doctorId]) ?: [];

        foreach ($consultations as $consultation) {

            $consultationId = (int) $consultation->consultation_id;

            $consultation->diagnoses = $this->model->getResults("
                SELECT
                    diagnosis_name,
                    diagnosis_type,
                    remarks
                FROM tbl_consultation_diagnoses
                WHERE consultation_id = ?
                ORDER BY diagnosis_id ASC
            ", [$consultationId]) ?: [];

            $consultation->services = $this->model->getResults("
                SELECT
                    service_name,
                    rate,
                    quantity,
                    total_amount,
                    remarks,
                    status
                FROM tbl_consultation_services
                WHERE consultation_id = ?
                ORDER BY consultation_service_id ASC
            ", [$consultationId]) ?: [];

            $prescriptions = $this->model->getResults("
                SELECT
                    prescription_id,
                    prescription_date,
                    instructions
                FROM tbl_prescriptions
                WHERE consultation_id = ?
                    AND doctor_id = ?
                ORDER BY prescription_date DESC
            ", [$consultationId, $doctorId]) ?: [];

            foreach ($prescriptions as $prescription) {
                $prescription->items = $this->model->getResults("
                    SELECT
                        medicine_name,
                        dosage,
                        frequency,
                        duration,
                        quantity,
                        instructions
                    FROM tbl_prescription_items
                    WHERE prescription_id = ?
                    ORDER BY prescription_item_id ASC
                ", [(int) $prescription->prescription_id]) ?: [];
            }

            $consultation->prescriptions = $prescriptions;
        }

        // Only referrals created by this doctor for this patient's completed consultations.
        $referrals = $this->model->getResults("
            SELECT
                r.referral_id,
                r.referred_to,
                r.reason,
                r.referral_date,
                r.remarks,
                c.consultation_date

            FROM tbl_referrals r

            INNER JOIN tbl_consultations c
                ON c.consultation_id = r.consultation_id

            WHERE c.child_id = ?
                AND c.doctor_id = ?
                AND c.status = 'Completed'
                AND r.doctor_id = ?

            ORDER BY r.referral_date DESC
        ", [$childId, $doctorId, $doctorId]) ?: [];

        return response()->json([
            'success' => true,
            'msg' => 'Patient print records loaded successfully.',
            'data' => [
                'patient' => $patient,
                'doctor' => $doctor,
                'consultations' => $consultations,
                'referrals' => $referrals
            ]
        ]);
    }

}
