<?php

namespace App\Http\Controllers\Components\AppointmentMonitoring;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class AppointmentMonitoring
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('AppointmentMonitoring');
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
        $content = view('pages.appointment-monitoring', $data)->render();
        $data['body_content'] = $content;
        return $data;
    }

    public static function js()
    {
        return ['js/appointment-monitoring'];
    }


    public function getAppointments()
    {
        $this->authorizeAdmin();
        $dateFrom = request()->input('date_from');
        $dateTo = request()->input('date_to');
        $status = request()->input('status');
        $doctorId = request()->input('doctor_id');

        $query = DB::table('tbl_appointments as a')
            ->leftJoin('tbl_child_profiles as c','c.child_id','=','a.child_id')
            ->leftJoin('tbl_users as p','p.user_id','=','a.user_id')
            ->leftJoin('tbl_users as d','d.user_id','=','a.doctor_id')
            ->leftJoin('tbl_doctor_schedule_slots as s','s.slot_id','=','a.slot_id')
            ->leftJoin('tbl_queues as q','q.appointment_id','=','a.appointment_id')
            ->select('a.appointment_id','a.appointment_number','a.appointment_date','a.start_time','a.end_time','a.status','a.reason','a.remarks',
                'c.first_name as child_first_name','c.last_name as child_last_name','p.fullname as parent_name',
                'd.fullname as doctor_name','q.status as queue_status','s.status as slot_status');
        if ($dateFrom) $query->whereDate('a.appointment_date','>=',$dateFrom);
        if ($dateTo) $query->whereDate('a.appointment_date','<=',$dateTo);
        if ($status) $query->where('a.status',$status);
        if ($doctorId) $query->where('a.doctor_id',$doctorId);

        $rows = $query->orderByDesc('a.appointment_date')->orderBy('a.start_time')->paginate(25);
        $doctors = DB::table('tbl_users')->where('user_role',2)->where('deleted',0)->where('status','ACTIVE')
            ->select('user_id','fullname')->orderBy('fullname')->get();
        return response()->json(['success'=>true,'appointments'=>$rows,'doctors'=>$doctors]);
    }

}
