<?php

namespace App\Http\Controllers\Components\DoctorReferral;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Throwable;

class DoctorReferral
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('DoctorReferral');
        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return ['js/doctor-referral'];
    }

    private function doctorId()
    {
        if ((int) ($this->session['user_role'] ?? 0) !== 2 || empty($this->session['user_id'])) {
            return 0;
        }
        return (int) $this->session['user_id'];
    }

    private function jsonResponse($success, $msg, $data = [])
    {
        return response()->json(['success' => $success, 'msg' => $msg, 'data' => $data]);
    }

    public function defaultPage($params)
    {
        $doctorId = $this->doctorId();
        if (!$doctorId) abort(403, 'Unauthorized access.');

        $paramsUrl = Helpers::allr();
        $data = [];
        $content = '';

        if (!isset($paramsUrl['page'])) {
            $data['referrals'] = $this->model->getResults("
                SELECT r.referral_id, r.consultation_id, r.referred_to, r.reason,
                       r.referral_date, r.remarks, cp.child_id, cp.first_name,
                       cp.middle_name, cp.last_name, a.appointment_number,
                       r.doctor_id, COALESCE(NULLIF(u.fullname, ''),
                           TRIM(CONCAT_WS(' ', u.first_name, NULLIF(u.middle_name, ''), u.last_name))) AS doctor_name
                FROM tbl_referrals r
                INNER JOIN tbl_consultations c ON c.consultation_id = r.consultation_id
                INNER JOIN tbl_appointments a ON a.appointment_id = c.appointment_id
                INNER JOIN tbl_child_profiles cp ON cp.child_id = c.child_id
                LEFT JOIN tbl_users u ON u.user_id = r.doctor_id
                WHERE r.doctor_id = ? AND c.doctor_id = ? AND c.status = 'Completed'
                ORDER BY r.referral_date DESC, r.referral_id DESC
            ", [$doctorId, $doctorId]) ?: [];

            $data['eligibleConsultations'] = $this->model->getResults("
                SELECT c.consultation_id, c.consultation_date, a.appointment_number,
                       cp.child_id, cp.first_name, cp.middle_name, cp.last_name
                FROM tbl_consultations c
                INNER JOIN tbl_appointments a ON a.appointment_id = c.appointment_id
                INNER JOIN tbl_child_profiles cp ON cp.child_id = c.child_id
                WHERE c.doctor_id = ? AND c.status = 'Completed' AND cp.status = 'Active'
                ORDER BY c.consultation_date DESC
            ", [$doctorId]) ?: [];

            $content = view('pages.doctor-referral', $data)->render();
        }
        $data['body_content'] = $content;
        return $data;
    }

    public function getReferral()
    {
        $doctorId = $this->doctorId();
        if (!$doctorId) return $this->jsonResponse(false, 'Unauthorized access.');

        $post = Helpers::post();
        $id = (int) ($post['referral_id'] ?? 0);
        if (!$id) return $this->jsonResponse(false, 'Invalid referral selected.');

        $referral = $this->model->getRow("
            SELECT r.*, c.consultation_date, cp.first_name, cp.middle_name,
                   cp.last_name, a.appointment_number,
                   COALESCE(NULLIF(u.fullname, ''),
                       TRIM(CONCAT_WS(' ', u.first_name, NULLIF(u.middle_name, ''), u.last_name))) AS doctor_name
            FROM tbl_referrals r
            INNER JOIN tbl_consultations c ON c.consultation_id = r.consultation_id
            INNER JOIN tbl_appointments a ON a.appointment_id = c.appointment_id
            INNER JOIN tbl_child_profiles cp ON cp.child_id = c.child_id
            LEFT JOIN tbl_users u ON u.user_id = r.doctor_id
            WHERE r.referral_id = ? AND r.doctor_id = ?
              AND c.doctor_id = ? AND c.status = 'Completed'
            LIMIT 1
        ", [$id, $doctorId, $doctorId]);

        if (!$referral) return $this->jsonResponse(false, 'Referral not found or access denied.');
        return $this->jsonResponse(true, 'Referral loaded successfully.', ['referral' => $referral]);
    }

    public function saveReferral()
    {
        $doctorId = $this->doctorId();
        if (!$doctorId) return $this->jsonResponse(false, 'Unauthorized access.');

        $post = Helpers::post();
        $id = (int) ($post['referral_id'] ?? 0);
        $consultationId = (int) ($post['consultation_id'] ?? 0);
        $referredTo = trim((string) ($post['referred_to'] ?? ''));
        $reason = trim((string) ($post['reason'] ?? ''));
        $dateInput = trim((string) ($post['referral_date'] ?? ''));
        $remarks = trim((string) ($post['remarks'] ?? ''));

        if (!$consultationId || $referredTo === '' || $reason === '' || $dateInput === '') {
            return $this->jsonResponse(false, 'Please complete all required fields.');
        }
        if (mb_strlen($referredTo) > 255 || mb_strlen($reason) > 10000 || mb_strlen($remarks) > 10000) {
            return $this->jsonResponse(false, 'One or more fields exceed the allowed length.');
        }
        $date = \DateTime::createFromFormat('Y-m-d\\TH:i', $dateInput);
        if (!$date || $date->format('Y-m-d\\TH:i') !== $dateInput) {
            return $this->jsonResponse(false, 'Please provide a valid referral date and time.');
        }

        try {
            $savedId = DB::transaction(function () use ($doctorId, $id, $consultationId, $referredTo, $reason, $date, $remarks) {
                $consultation = DB::table('tbl_consultations')
                    ->where('consultation_id', $consultationId)
                    ->where('doctor_id', $doctorId)
                    ->where('status', 'Completed')
                    ->lockForUpdate()->first();
                if (!$consultation) throw new \Exception('Only your completed consultations can be referred.');

                $payload = [
                    'consultation_id' => $consultationId,
                    'doctor_id' => $doctorId,
                    'referred_to' => $referredTo,
                    'reason' => $reason,
                    'referral_date' => $date->format('Y-m-d H:i:00'),
                    'remarks' => $remarks !== '' ? $remarks : null
                ];

                if ($id) {
                    $existing = DB::table('tbl_referrals')->where('referral_id', $id)
                        ->where('doctor_id', $doctorId)->lockForUpdate()->first();
                    if (!$existing) throw new \Exception('Referral not found or access denied.');
                    DB::table('tbl_referrals')->where('referral_id', $id)->where('doctor_id', $doctorId)->update($payload);
                    return $id;
                }
                $payload['created_at'] = now();
                return DB::table('tbl_referrals')->insertGetId($payload);
            });
            return $this->jsonResponse(true, $id ? 'Referral updated successfully.' : 'Referral created successfully.', ['referral_id' => $savedId]);
        } catch (Throwable $e) {
            \Log::error('Doctor referral save failed', ['doctor_id' => $doctorId, 'consultation_id' => $consultationId, 'error' => $e->getMessage()]);
            return $this->jsonResponse(false, $e instanceof \Exception ? $e->getMessage() : 'Unable to save referral. Please try again.');
        }
    }

    public function deleteReferral()
    {
        $doctorId = $this->doctorId();
        if (!$doctorId) return $this->jsonResponse(false, 'Unauthorized access.');
        $post = Helpers::post();
        $id = (int) ($post['referral_id'] ?? 0);
        if (!$id) return $this->jsonResponse(false, 'Invalid referral selected.');

        $deleted = DB::table('tbl_referrals')
            ->where('referral_id', $id)
            ->where('doctor_id', $doctorId)
            ->whereExists(function ($q) use ($doctorId) {
                $q->select(DB::raw(1))->from('tbl_consultations')
                    ->whereColumn('tbl_consultations.consultation_id', 'tbl_referrals.consultation_id')
                    ->where('tbl_consultations.doctor_id', $doctorId)
                    ->where('tbl_consultations.status', 'Completed');
            })->delete();

        return $deleted
            ? $this->jsonResponse(true, 'Referral deleted successfully.')
            : $this->jsonResponse(false, 'Referral not found or access denied.');
    }
}
