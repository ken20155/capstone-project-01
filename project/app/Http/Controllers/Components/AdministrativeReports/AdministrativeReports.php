<?php

namespace App\Http\Controllers\Components\AdministrativeReports;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class AdministrativeReports
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('AdministrativeReports');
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
        $content = view('pages.administrative-reports', $data)->render();
        $data['body_content'] = $content;
        return $data;
    }

    public static function js()
    {
        return ['js/administrative-reports'];
    }


    public function getReport()
    {
        $this->authorizeAdmin();
        $from = request()->input('date_from') ?: date('Y-m-01');
        $to = request()->input('date_to') ?: date('Y-m-d');
        $type = request()->input('report_type','appointments');

        if ($type === 'billing') {
            $rows = DB::table('tbl_billing as b')
                ->leftJoin('tbl_users as p','p.user_id','=','b.user_id')
                ->whereBetween('b.billing_date',[$from,$to])
                ->select('b.invoice_number','b.billing_date','b.subtotal','b.discount_amount','b.total_amount','b.status','p.fullname as parent_name')
                ->orderBy('b.billing_date')->get();
            $totals = ['records'=>$rows->count(),'amount'=>(float)$rows->sum('total_amount')];
        } else {
            $rows = DB::table('tbl_appointments as a')
                ->leftJoin('tbl_child_profiles as c','c.child_id','=','a.child_id')
                ->leftJoin('tbl_users as d','d.user_id','=','a.doctor_id')
                ->whereBetween('a.appointment_date',[$from,$to])
                ->select('a.appointment_number','a.appointment_date','a.start_time','a.end_time','a.status',
                    DB::raw("TRIM(CONCAT(COALESCE(c.first_name,''),' ',COALESCE(c.last_name,''))) as patient_name"),
                    'd.fullname as doctor_name')
                ->orderBy('a.appointment_date')->orderBy('a.start_time')->get();
            $totals = ['records'=>$rows->count(),'completed'=>$rows->where('status','Completed')->count(),'cancelled'=>$rows->where('status','Cancelled')->count()];
        }
        return response()->json(['success'=>true,'report_type'=>$type,'date_from'=>$from,'date_to'=>$to,'totals'=>$totals,'rows'=>$rows]);
    }

}
