<?php

namespace App\Http\Controllers\Components\ParentMedicalRecords;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;

class ParentMedicalRecords
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();

        Helpers::getView('ParentMedicalRecords');

        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return [
            'js/parent-medical-records'
        ];
    }

    private function parentId()
    {
        if (
            (int) ($this->session['user_role'] ?? 0) !== 3 ||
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
        $parentId = $this->parentId();

        if (!$parentId) {
            abort(403, 'Unauthorized access.');
        }

        $children = $this->model->getResults("
            SELECT
                child_id,
                first_name,
                middle_name,
                last_name,
                date_of_birth,
                sex,
                blood_type,
                status
            FROM tbl_child_profiles
            WHERE user_id = ?
              AND status = 'Active'
            ORDER BY first_name ASC
        ", [$parentId]) ?: [];

        $data['children'] = $children;

        $data['body_content'] = view(
            'pages.parent-medical-records',
            $data
        )->render();

        return $data;
    }

    /**
     * Get the selected child's permitted medical records.
     * All queries are scoped to the logged-in parent.
     */
    public function getPatientRecord()
    {
        $parentId = $this->parentId();

        if (!$parentId) {
            return $this->jsonResponse(
                false,
                'Unauthorized access.'
            );
        }

        $post = Helpers::post();
        $childId = (int) ($post['child_id'] ?? 0);

        if (!$childId) {
            return $this->jsonResponse(
                false,
                'Please select a valid child profile.'
            );
        }

        // Verify that the selected child belongs to this parent.
        $child = $this->model->getRow("
            SELECT
                cp.child_id,
                cp.user_id,
                cp.first_name,
                cp.middle_name,
                cp.last_name,
                cp.date_of_birth,
                TIMESTAMPDIFF(
                    YEAR,
                    cp.date_of_birth,
                    CURDATE()
                ) AS age,
                cp.sex,
                cp.blood_type,
                cp.allergies,
                cp.medical_history,
                cp.status,

                pmr.family_medical_history,
                pmr.current_medications,
                pmr.additional_notes

            FROM tbl_child_profiles cp

            LEFT JOIN tbl_patient_medical_records pmr
                ON pmr.child_id = cp.child_id

            WHERE cp.child_id = ?
              AND cp.user_id = ?
              AND cp.status = 'Active'

            LIMIT 1
        ", [$childId, $parentId]);

        if (!$child) {
            return $this->jsonResponse(
                false,
                'Child profile not found or you are not authorized to access it.'
            );
        }

        // Only completed consultations are visible to parents.
        $consultations = $this->model->getResults("
            SELECT
                c.consultation_id,
                c.doctor_id,
                c.appointment_id,
                c.consultation_date,
                c.chief_complaint,
                c.clinical_notes,
                c.assessment,
                c.treatment_plan,
                c.recommendations,
                c.follow_up_date,
                c.status,

                a.appointment_number,
                a.appointment_date,

                u.fullname AS doctor_name,
                u.specialization AS doctor_specialization,
                u.credentials AS doctor_credentials

            FROM tbl_consultations c

            INNER JOIN tbl_appointments a
                ON a.appointment_id = c.appointment_id
               AND a.child_id = c.child_id
               AND a.user_id = ?

            LEFT JOIN tbl_users u
                ON u.user_id = c.doctor_id
               AND u.user_role = 2

            WHERE c.child_id = ?
              AND c.status = 'Completed'

            ORDER BY c.consultation_date DESC
        ", [$parentId, $childId]) ?: [];

        foreach ($consultations as $consultation) {

            $consultationId = (int) $consultation->consultation_id;

            // Diagnoses
            $consultation->diagnoses = $this->model->getResults("
                SELECT
                    diagnosis_id,
                    diagnosis_name,
                    diagnosis_type,
                    remarks,
                    created_at
                FROM tbl_consultation_diagnoses
                WHERE consultation_id = ?
                ORDER BY diagnosis_id ASC
            ", [$consultationId]) ?: [];

            // Services recorded during the consultation
            $consultation->services = $this->model->getResults("
                SELECT
                    consultation_service_id,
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

            // Prescription header
            $prescription = $this->model->getRow("
                SELECT
                    prescription_id,
                    prescription_date,
                    instructions
                FROM tbl_prescriptions
                WHERE consultation_id = ?
                  AND doctor_id = ?
                ORDER BY prescription_id DESC
                LIMIT 1
            ", [$consultationId, $consultation->doctor_id ?? 0]);

            // Prescription items
            if ($prescription) {
                $prescription->items = $this->model->getResults("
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
                ", [$prescription->prescription_id]) ?: [];
            }

            $consultation->prescription = $prescription;
        }

        // Referrals belonging to the child's completed consultations.
        $referrals = $this->model->getResults("
            SELECT
                r.referral_id,
                r.consultation_id,
                r.referred_to,
                r.reason,
                r.referral_date,
                r.remarks,

                u.fullname AS referring_doctor,
                u.specialization AS doctor_specialization,

                c.consultation_date

            FROM tbl_referrals r

            INNER JOIN tbl_consultations c
                ON c.consultation_id = r.consultation_id
               AND c.child_id = ?
               AND c.status = 'Completed'

            INNER JOIN tbl_appointments a
                ON a.appointment_id = c.appointment_id
               AND a.user_id = ?

            LEFT JOIN tbl_users u
                ON u.user_id = r.doctor_id
               AND u.user_role = 2

            ORDER BY r.referral_date DESC
        ", [$childId, $parentId]) ?: [];

        return $this->jsonResponse(
            true,
            'Patient medical records loaded successfully.',
            [
                'patient' => $child,
                'consultations' => $consultations,
                'referrals' => $referrals
            ]
        );
    }
}
