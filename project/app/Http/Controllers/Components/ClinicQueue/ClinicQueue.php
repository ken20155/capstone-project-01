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

    /** Send one SMS event per queue entry. The unique key in tbl_queue_sms_logs
     * prevents duplicate messages when the queue page refreshes or is polled.
     */
    private function sendQueueSms($queueId, $eventType, $message)
    {
        try {
            $recipient = DB::table('tbl_queues as q')
                ->join('tbl_appointments as a', 'a.appointment_id', '=', 'q.appointment_id')
                ->leftJoin('tbl_users as u', 'u.user_id', '=', 'a.user_id')
                ->where('q.queue_id', $queueId)
                ->value('u.phone_number');

            $recipient = trim((string)$recipient);
            if ($recipient === '') {
                return false;
            }

            // Claim the event first. A duplicate event will not send another SMS.
            $inserted = DB::table('tbl_queue_sms_logs')->insertOrIgnore([
                'queue_id' => $queueId,
                'event_type' => $eventType,
                'recipient' => $recipient,
                'message' => $message,
                'status' => 'Sending',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            if (!$inserted) {
                return false;
            }

            $sms = [
                'action' => '/sms_messages',
                'recipient' => $recipient,
                'content' => $message
            ];

            $response = Helpers::smsSenderV3($sms);
            $responseText = is_string($response)
                ? $response
                : json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            // Treat explicit failure responses as failed; otherwise preserve the helper's response.
            $failed = false;
            if (is_array($response)) {
                $failed = (isset($response['success']) && $response['success'] === false)
                    || (isset($response['status']) && in_array(strtolower((string)$response['status']), ['failed', 'error'], true));
            } elseif (is_object($response)) {
                $failed = (isset($response->success) && $response->success === false)
                    || (isset($response->status) && in_array(strtolower((string)$response->status), ['failed', 'error'], true));
            }

            DB::table('tbl_queue_sms_logs')
                ->where('queue_id', $queueId)
                ->where('event_type', $eventType)
                ->update([
                    'status' => $failed ? 'Failed' : 'Sent',
                    'response' => $responseText,
                    'sent_at' => $failed ? null : now(),
                    'updated_at' => now()
                ]);

            return !$failed;
        } catch (Throwable $e) {
            // SMS errors must not roll back check-in or queue actions.
            try {
                DB::table('tbl_queue_sms_logs')->where('queue_id', $queueId)
                    ->where('event_type', $eventType)
                    ->update(['status' => 'Failed', 'response' => $e->getMessage(), 'updated_at' => now()]);
            } catch (Throwable $ignored) {
                // The log table may not have been installed yet.
            }
            return false;
        }
    }

    /** Return the waiting patient's live rank, based on queue_order. */
    private function getQueuePosition($queueId)
    {
        $queue = DB::table('tbl_queues')
            ->where('queue_id', $queueId)
            ->whereIn('status', ['Waiting', 'Pending'])
            ->first();

        if (!$queue) return null;

        return DB::table('tbl_queues')
            ->where('queue_date', $queue->queue_date)
            ->whereIn('status', ['Waiting', 'Pending'])
            ->where(function ($query) use ($queue) {
                $query->where('queue_order', '<', $queue->queue_order)
                    ->orWhere(function ($sub) use ($queue) {
                        $sub->where('queue_order', $queue->queue_order)
                            ->where('queue_id', '<=', $queue->queue_id);
                    });
            })
            ->count();
    }

    /** Notify whoever is currently third in the active waiting line. */
    private function notifyThirdInQueue()
    {
        $third = DB::table('tbl_queues')
            ->where('queue_date', date('Y-m-d'))
            ->whereIn('status', ['Waiting', 'Pending'])
            ->orderBy('queue_order')
            ->orderBy('queue_id')
            ->skip(2)
            ->first();

        if ($third) {
            $message = 'Your queue position is now #3. Please get ready; your turn is approaching.';
            $this->sendQueueSms((int)$third->queue_id, 'position_3', $message);
        }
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
            $position = $this->getQueuePosition($queueId);
            if ($position !== null) {
                $message = 'Check-in successful. Your current queue position is #' . $position . '. Please wait for your turn.';
                $this->sendQueueSms($queueId, 'check_in', $message);
            }
            $this->notifyThirdInQueue();

            return $this->jsonResponse(true, 'Patient checked in and added to the queue.', [
                'queue_id' => $queueId,
                'queue_position' => $position
            ]);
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
            // Queue position may have changed after call, skip, requeue, or cancel.
            $this->notifyThirdInQueue();

            $messages = ['call'=>'Patient marked as In Consultation.','skip'=>'Patient skipped.',
                'requeue'=>'Patient returned to the end of the queue.','cancel'=>'Queue entry cancelled.'];
            return $this->jsonResponse(true, $messages[$action]);
        } catch (Throwable $e) {
            return $this->jsonResponse(false, $e instanceof \Exception ? $e->getMessage() : 'Unable to update the queue.');
        }
    }
}
