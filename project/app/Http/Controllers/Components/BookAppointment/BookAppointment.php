<?php

namespace App\Http\Controllers\Components\BookAppointment;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Throwable;

class BookAppointment
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('BookAppointment');
        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return [
            'js/bookappointment'
        ];
    }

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

    public function defaultPage($params)
    {
     
        $data = [];
        $params_url = Helpers::allr();

        if (!isset($params_url['page'])) {

            if (!$this->isPatientParent()) {
                abort(403, 'Unauthorized access.');
            }

            $parentId = $this->parentId();

            $data['children'] = DB::table('tbl_child_profiles')
                ->where('user_id', $parentId)
                ->where('status', 'Active')
                ->orderBy('first_name')
                ->get();

            $content = view('pages.bookappointment', $data)->render();
        } else {
            $content = '';
        }

        $data['body_content'] = $content;

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD ACTIVE DOCTORS
    |--------------------------------------------------------------------------
    */

    public function loadDoctors()
    {
        if (!$this->isPatientParent()) {
            return response()->json([
                'success' => false,
                'msg' => 'Unauthorized access.'
            ], 403);
        }

        $doctors = DB::table('tbl_users')
            ->select(
                'user_id',
                'first_name',
                'middle_name',
                'last_name',
                'specialization'
            )
            ->where('user_role', 2)
            ->whereRaw('LOWER(status) = ?', ['active'])
            ->where('deleted', 0)
            ->orderBy('first_name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $doctors
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD AVAILABLE DATES
    |--------------------------------------------------------------------------
    */

    public function loadAvailableDates()
    {
        if (!$this->isPatientParent()) {
            return response()->json([
                'success' => false,
                'msg' => 'Unauthorized access.'
            ], 403);
        }

        $doctorId = (int) request()->input('doctor_id');

        if (!$doctorId) {
            return response()->json([
                'success' => false,
                'msg' => 'Please select a doctor.'
            ]);
        }

        $dates = DB::table('tbl_doctor_schedule_slots')
            ->where('doctor_id', $doctorId)
            ->where('status', 'Available')
            ->whereDate('appointment_date', '>=', Carbon::today()->toDateString())
            ->whereDate('appointment_date', '<=', Carbon::today()->addMonths(3)->toDateString())
            ->select('appointment_date')
            ->distinct()
            ->orderBy('appointment_date')
            ->pluck('appointment_date');

        return response()->json([
            'success' => true,
            'data' => $dates
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD AVAILABLE TIMES
    |--------------------------------------------------------------------------
    */

    public function loadAvailableTimes()
    {
        if (!$this->isPatientParent()) {
            return response()->json([
                'success' => false,
                'msg' => 'Unauthorized access.'
            ], 403);
        }

        $doctorId = (int) request()->input('doctor_id');
        $date = request()->input('appointment_date');

        if (!$doctorId || !$date) {
            return response()->json([
                'success' => false,
                'msg' => 'Doctor and appointment date are required.'
            ]);
        }

        try {
            $parsedDate = Carbon::createFromFormat('Y-m-d', $date);

            if (!$parsedDate || $parsedDate->format('Y-m-d') !== $date
                || $parsedDate->lt(Carbon::today())
                || $parsedDate->gt(Carbon::today()->addMonths(3))) {
                return response()->json([
                    'success' => false,
                    'msg' => 'Invalid appointment date.'
                ]);
            }
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'msg' => 'Invalid appointment date.'
            ]);
        }

        $slots = DB::table('tbl_doctor_schedule_slots')
            ->where('doctor_id', $doctorId)
            ->where('appointment_date', $date)
            ->where('status', 'Available')
            ->orderBy('start_time')
            ->get([
                'slot_id',
                'start_time',
                'end_time'
            ]);

        return response()->json([
            'success' => true,
            'data' => $slots
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SUBMIT APPOINTMENT
    |--------------------------------------------------------------------------
    */

    public function submitBooking()
    {
        if (!$this->isPatientParent()) {
            return response()->json([
                'success' => false,
                'msg' => 'Unauthorized access.'
            ], 403);
        }

        $parentId = $this->parentId();

        $childId = (int) request()->input('child_id');
        $slotId = (int) request()->input('slot_id');
        $reason = trim((string) request()->input('reason', ''));

        if (!$childId || !$slotId || $reason === '') {
            return response()->json([
                'success' => false,
                'msg' => 'Please complete all required fields.'
            ]);
        }

        if (mb_strlen($reason) > 2000) {
            return response()->json([
                'success' => false,
                'msg' => 'The consultation reason is too long.'
            ]);
        }

        try {

            $result = DB::transaction(function () use (
                $parentId,
                $childId,
                $slotId,
                $reason
            ) {

                // Verify that the selected child belongs to this parent.
                $child = DB::table('tbl_child_profiles')
                    ->where('child_id', $childId)
                    ->where('user_id', $parentId)
                    ->where('status', 'Active')
                    ->first();

                if (!$child) {
                    throw new \Exception(
                        'Selected child profile is invalid.'
                    );
                }

                // Lock the slot to prevent simultaneous bookings.
                $slot = DB::table('tbl_doctor_schedule_slots')
                    ->where('slot_id', $slotId)
                    ->lockForUpdate()
                    ->first();

                if (!$slot || $slot->status !== 'Available') {
                    throw new \Exception(
                        'This appointment slot is no longer available. Please select another time.'
                    );
                }

                if ($slot->appointment_date < Carbon::today()->toDateString()
                    || $slot->appointment_date > Carbon::today()->addMonths(3)->toDateString()) {
                    throw new \Exception(
                        'The selected appointment date is no longer valid.'
                    );
                }

                // Verify that the doctor is still active.
                $doctor = DB::table('tbl_users')
                    ->where('user_id', $slot->doctor_id)
                    ->where('user_role', 2)
                    ->whereRaw('LOWER(status) = ?', ['active'])
                    ->where('deleted', 0)
                    ->first();

                if (!$doctor) {
                    throw new \Exception(
                        'The selected doctor is currently unavailable.'
                    );
                }

                // Generate a unique appointment number.
                do {
                    $appointmentNumber = 'APT-' . strtoupper(Str::random(10));

                    $exists = DB::table('tbl_appointments')
                        ->where('appointment_number', $appointmentNumber)
                        ->exists();

                } while ($exists);

                DB::table('tbl_appointments')->insert([
                    'user_id' => $parentId,
                    'child_id' => $childId,
                    'doctor_id' => $slot->doctor_id,
                    'slot_id' => $slot->slot_id,
                    'appointment_number' => $appointmentNumber,
                    'appointment_date' => $slot->appointment_date,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'reason' => $reason,
                    'status' => 'Pending',
                    'remarks' => null,
                    'created_at' => now(),
                    'updated_at' => null
                ]);

                // Mark the selected slot as Booked.
                $updated = DB::table('tbl_doctor_schedule_slots')
                    ->where('slot_id', $slotId)
                    ->where('status', 'Available')
                    ->update([
                        'status' => 'Booked',
                        'updated_at' => now()
                    ]);

                if (!$updated) {
                    throw new \Exception(
                        'Unable to reserve the selected slot. Please try again.'
                    );
                }

                return [
                    'appointment_number' => $appointmentNumber,
                    'appointment_date' => $slot->appointment_date,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time
                ];
            });

            return response()->json([
                'success' => true,
                'msg' => 'Your appointment request has been submitted successfully.',
                'data' => $result
            ]);

        } catch (Throwable $e) {

            \Log::error('Patient appointment booking failed', [
                'parent_id' => $parentId,
                'child_id' => $childId,
                'slot_id' => $slotId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'msg' => $e instanceof \Exception
                    ? $e->getMessage()
                    : 'Something went wrong while booking your appointment.'
            ]);
        }
    }
}
