<?php

namespace App\Http\Controllers\Components\ClinicOperations;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ClinicOperations
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('ClinicOperations');
        $this->session = Helpers::session()['session'] ?? [];
    }

    private function authorizeAdmin()
    {
        if ((int) ($this->session['user_role'] ?? 0) !== 1) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function defaultPage($params)
    {
        $this->authorizeAdmin();
        $data = [];
        $params_url = Helpers::allr();
        $content = view('pages.clinic-operations', $data)->render();
        $data['body_content'] = $content;
        return $data;
    }

    public static function js()
    {
        return ['js/clinic-operations'];
    }


    public function getOperationsOverview()
    {
        $this->authorizeAdmin();
        $today = date('Y-m-d');

        $appointmentCounts = DB::table('tbl_appointments')
            ->whereDate('appointment_date',$today)
            ->selectRaw("COUNT(*) as total, SUM(status='Pending') as pending, SUM(status='Confirmed') as confirmed, SUM(status='Completed') as completed, SUM(status='Cancelled') as cancelled, SUM(status='No Show') as no_show")
            ->first();

        $queueCounts = DB::table('tbl_queues')->whereDate('queue_date',$today)
            ->selectRaw("COUNT(*) as total, SUM(status='Waiting') as waiting, SUM(status='Pending') as pending, SUM(status='In Consultation') as in_consultation, SUM(status='Completed') as completed, SUM(status='Skipped') as skipped, SUM(status='Cancelled') as cancelled")
            ->first();

        $consultations = DB::table('tbl_consultations')->whereDate('consultation_date',$today)
            ->selectRaw("COUNT(*) as total, SUM(status='Draft') as draft, SUM(status='Completed') as completed")->first();

        $collections = (float) DB::table('tbl_payments')->where('status','Posted')->whereDate('payment_date',$today)->sum('amount_paid');

        $doctorSchedules = DB::table('tbl_doctor_schedule_slots as s')
            ->join('tbl_users as d','d.user_id','=','s.doctor_id')
            ->whereDate('s.appointment_date',$today)
            ->select('d.user_id','d.fullname as doctor_name',DB::raw('COUNT(*) as total_slots'),
                DB::raw("SUM(s.status='Booked') as booked_slots"),DB::raw("SUM(s.status='Available') as available_slots"))
            ->groupBy('d.user_id','d.fullname')->orderBy('d.fullname')->get();

        return response()->json([
            'success'=>true,
            'appointments'=>$appointmentCounts,
            'queue'=>$queueCounts,
            'consultations'=>$consultations,
            'today_collections'=>$collections,
            'doctor_schedules'=>$doctorSchedules
        ]);
    }

}
