<?php

namespace App\Http\Controllers\Components\ClinicQueue;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Throwable;

class ClinicQueue
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('ClinicQueue');
        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return ['js/clinic-queue'];
    }

    private function staffId()
    {
        if ((int)($this->session['user_role'] ?? 0) !== 4 || empty($this->session['user_id'])) {
            return 0;
        }
        return (int)$this->session['user_id'];
    }

    private function jsonResponse($success, $msg, $data = [])
    {
        return response()->json(['success' => $success, 'msg' => $msg, 'data' => $data]);
    }

    public function defaultPage($params)
    {
        if (!$this->staffId()) abort(403, 'Unauthorized access.');
        $paramsUrl = Helpers::allr();
        $content = '';
        if (!isset($paramsUrl['page'])) $content = view('pages.clinic-queue')->render();
        return ['body_content' => $content];
    }

    public function getEligibleAppointments()
    {
        if (!$this->staffId()) return $this->jsonResponse(false, 'Unauthorized access.');

        $rows = DB::table('tbl_appointments as a')
            ->join('tbl_child_profiles as cp', 'cp.child_id', '=', 'a.child_id')
            ->leftJoin('tbl_users as p', 'p.user_id', '=', 'a.user_id')
            ->leftJoin('tbl_users as d', 'd.user_id', '=', 'a.doctor_id')
            ->leftJoin('tbl_queues as q', 'q.appointment_id', '=', 'a.appointment_id')
            ->whereDate('a.appointment_date', date('Y-m-d'))
            ->where('a.status', 'Confirmed')
            ->where('cp.status', 'Active')
            ->whereNull('q.queue_id')
            ->select('a.appointment_id','a.appointment_number','a.start_time','a.end_time',
                'cp.first_name','cp.middle_name','cp.last_name',
                'p.fullname as parent_name','d.fullname as doctor_name')
            ->orderBy('a.start_time')->get();

        return $this->jsonResponse(true, 'Eligible appointments loaded.', ['appointments' => $rows]);
    }

    public function getQueue()
    {
        if (!$this->staffId()) return $this->jsonResponse(false, 'Unauthorized access.');

        $rows = DB::table('tbl_queues as q')
            ->join('tbl_appointments as a', 'a.appointment_id', '=', 'q.appointment_id')
            ->join('tbl_child_profiles as cp', 'cp.child_id', '=', 'a.child_id')
            ->leftJoin('tbl_users as d', 'd.user_id', '=', 'a.doctor_id')
            ->leftJoin('tbl_consultations as c', 'c.appointment_id', '=', 'a.appointment_id')
            ->where('q.queue_date', date('Y-m-d'))
            ->select('q.queue_id','q.appointment_id','q.appointment_number','q.queue_date',
                'q.queue_order','q.status','q.checked_in_at','q.called_at','q.notes',
                'a.start_time','a.end_time','a.status as appointment_status',
                'cp.first_name','cp.middle_name','cp.last_name','d.fullname as doctor_name',
                'c.status as consultation_status')
            ->orderByRaw("FIELD(q.status, 'In Consultation', 'Waiting', 'Pending', 'Skipped', 'Completed', 'Cancelled')")
            ->orderBy('q.queue_order')->get();

        return $this->jsonResponse(true, 'Queue loaded.', ['queue' => $rows, 'queue_date' => date('Y-m-d')]);
    }

    public function checkIn()
    {
        $staffId = $this->staffId();
        if (!$staffId) return $this->jsonResponse(false, 'Unauthorized access.');
        $post = Helpers::post();
        $appointmentId = (int)($post['appointment_id'] ?? 0);
        if (!$appointmentId) return $this->jsonResponse(false, 'Please select an appointment.');

        try {
            $queueId = DB::transaction(function () use ($appointmentId, $staffId) {
                $appointment = DB::table('tbl_appointments')->where('appointment_id', $appointmentId)->lockForUpdate()->first();
                if (!$appointment) throw new \Exception('Appointment not found.');
                if ($appointment->status !== 'Confirmed') throw new \Exception('Only confirmed appointments can be checked in.');
                if ($appointment->appointment_date !== date('Y-m-d')) throw new \Exception('Only appointments scheduled for today can be checked in.');
                $existing = DB::table('tbl_queues')->where('appointment_id', $appointmentId)->lockForUpdate()->first();
                if ($existing) throw new \Exception('This appointment already has a queue entry.');
                $lastOrder = (int)DB::table('tbl_queues')->where('queue_date', date('Y-m-d'))->max('queue_order');
                return DB::table('tbl_queues')->insertGetId([
                    'appointment_id' => $appointmentId,
                    'appointment_number' => $appointment->appointment_number,
                    'queue_date' => date('Y-m-d'),
                    'queue_order' => $lastOrder + 1,
                    'status' => 'Waiting',
                    'checked_in_at' => now(),
                    'created_by' => $staffId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            });
            return $this->jsonResponse(true, 'Patient checked in and added to the queue.', ['queue_id' => $queueId]);
        } catch (Throwable $e) {
            return $this->jsonResponse(false, $e instanceof \Exception ? $e->getMessage() : 'Unable to check in this patient.');
        }
    }

    public function updateQueueStatus()
    {
        $staffId = $this->staffId();
        if (!$staffId) return $this->jsonResponse(false, 'Unauthorized access.');
        $post = Helpers::post();
        $queueId = (int)($post['queue_id'] ?? 0);
        $action = trim((string)($post['action'] ?? ''));
        if (!$queueId || !in_array($action, ['call','skip','requeue','cancel'], true)) {
            return $this->jsonResponse(false, 'Invalid queue action.');
        }

        try {
            DB::transaction(function () use ($queueId, $action, $staffId) {
                $queue = DB::table('tbl_queues')->where('queue_id', $queueId)->lockForUpdate()->first();
                if (!$queue || $queue->queue_date !== date('Y-m-d')) throw new \Exception('Queue entry not found for today.');
                if (in_array($queue->status, ['Completed','Cancelled'], true)) throw new \Exception('This queue entry is already closed.');

                $update = ['updated_by' => $staffId, 'updated_at' => now()];
                if ($action === 'call') {
                    if (!in_array($queue->status, ['Waiting','Pending'], true)) throw new \Exception('Only waiting patients can be called.');
                    $busy = DB::table('tbl_queues')->where('queue_date', date('Y-m-d'))
                        ->where('status', 'In Consultation')->where('queue_id', '<>', $queueId)->exists();
                    if ($busy) throw new \Exception('There is already a patient marked In Consultation.');
                    $update['status'] = 'In Consultation';
                    $update['called_at'] = now();
                } elseif ($action === 'skip') {
                    if (!in_array($queue->status, ['Waiting','Pending'], true)) throw new \Exception('Only waiting patients can be skipped.');
                    $update['status'] = 'Skipped';
                    $update['skipped_at'] = now();
                } elseif ($action === 'requeue') {
                    if ($queue->status !== 'Skipped') throw new \Exception('Only skipped patients can be returned to the queue.');
                    $lastOrder = (int)DB::table('tbl_queues')->where('queue_date', date('Y-m-d'))->max('queue_order');
                    $update['status'] = 'Pending';
                    $update['queue_order'] = $lastOrder + 1;
                    $update['skipped_at'] = null;
                } elseif ($action === 'cancel') {
                    if ($queue->status === 'In Consultation') throw new \Exception('A patient already in consultation cannot be cancelled from the queue.');
                    $update['status'] = 'Cancelled';
                    $update['cancelled_at'] = now();
                }
                DB::table('tbl_queues')->where('queue_id', $queueId)->update($update);
            });
            $messages = ['call'=>'Patient marked as In Consultation.','skip'=>'Patient skipped.',
                'requeue'=>'Patient returned to the end of the queue.','cancel'=>'Queue entry cancelled.'];
            return $this->jsonResponse(true, $messages[$action]);
        } catch (Throwable $e) {
            return $this->jsonResponse(false, $e instanceof \Exception ? $e->getMessage() : 'Unable to update the queue.');
        }
    }
}
