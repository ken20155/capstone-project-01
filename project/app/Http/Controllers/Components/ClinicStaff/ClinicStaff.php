<?php
namespace App\Http\Controllers\Components\ClinicStaff;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ClinicStaff
{
    protected $model, $module, $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('ClinicStaff');
        $this->session = Helpers::session()['session'] ?? [];
    }

    private function authorizeStaff()
    {
        if ((int)($this->session['user_id'] ?? 0) <= 0 || (int)($this->session['user_role'] ?? 0) !== 4) {
            abort(403, 'Unauthorized access.');
        }
    }

    private function result($success, $message, $data = [])
    {
        return response()->json(array_merge(['success' => $success, 'message' => $message], $data));
    }

    public function defaultPage()
    {
        $this->authorizeStaff();
        return ['body_content' => view('pages.clinic-staff')->render()];
    }

    public function getDashboard()
    {
        $this->authorizeStaff();
        try {
            $today = date('Y-m-d');
            $counts = [
                'appointments_today' => DB::table('tbl_appointments')->whereDate('appointment_date',$today)->whereNotIn('status',['Cancelled','Rejected'])->count(),
                'pending_appointments' => DB::table('tbl_appointments')->where('status','Pending')->count(),
                'total_patients' => DB::table('tbl_child_profiles')->where('status','Active')->count(),
                'unpaid_invoices' => DB::table('tbl_billing')->whereIn('status',['Unpaid','Partially Paid'])->count(),
                'today_collections' => DB::table('tbl_payments')->where('status','Posted')->whereDate('payment_date',$today)->sum('amount_paid')
            ];
            $appointments = DB::table('tbl_appointments as a')
                ->join('tbl_child_profiles as c','c.child_id','=','a.child_id')
                ->leftJoin('tbl_users as d','d.user_id','=','a.doctor_id')
                ->select('a.appointment_number','a.start_time','a.end_time','a.status','c.first_name','c.last_name','d.fullname as doctor_name')
                ->whereDate('a.appointment_date',$today)->orderBy('a.start_time')->limit(10)->get();
            return $this->result(true,'Dashboard loaded.',['counts'=>$counts,'appointments'=>$appointments]);
        } catch (Throwable $e) {
            Log::error('Clinic Staff dashboard: '.$e->getMessage());
            return $this->result(false,'Unable to load dashboard.');
        }
    }

    public function getAppointments()
    {
        $this->authorizeStaff();
        try {
            $p=Helpers::post(); $search=trim($p['search']??'');
            $q=DB::table('tbl_appointments as a')
                ->join('tbl_child_profiles as c','c.child_id','=','a.child_id')
                ->leftJoin('tbl_users as par','par.user_id','=','a.user_id')
                ->leftJoin('tbl_users as doc','doc.user_id','=','a.doctor_id')
                ->select('a.*','c.first_name as child_first_name','c.last_name as child_last_name','par.fullname as parent_name','doc.fullname as doctor_name');
            if (!empty($p['appointment_date'])) $q->whereDate('a.appointment_date',$p['appointment_date']);
            if (!empty($p['status'])) $q->where('a.status',$p['status']);
            if ($search!=='') $q->where(function($w) use($search) {
                $w->where('a.appointment_number','like',"%$search%")->orWhere('c.first_name','like',"%$search%")
                  ->orWhere('c.last_name','like',"%$search%")->orWhere('par.fullname','like',"%$search%");
            });
            return $this->result(true,'Appointments loaded.',['appointments'=>$q->orderByDesc('a.appointment_date')->orderBy('a.start_time')->limit(300)->get()]);
        } catch (Throwable $e) {
            Log::error('Clinic Staff appointments: '.$e->getMessage());
            return $this->result(false,'Unable to load appointments.');
        }
    }

    public function updateAppointment()
    {
        $this->authorizeStaff(); $p=Helpers::post();
        $v=Validator::make($p,['appointment_id'=>'required|integer|min:1','status'=>'required|in:Confirmed,Cancelled,Rejected,No Show']);
        if($v->fails()) return $this->result(false,$v->errors()->first());
        try {
            DB::transaction(function() use($p) {
                $a=DB::table('tbl_appointments')->where('appointment_id',(int)$p['appointment_id'])->lockForUpdate()->first();
                if(!$a) throw new \RuntimeException('Appointment not found.');
                if(in_array($a->status,['Completed','Cancelled','Rejected','No Show'],true)) throw new \RuntimeException('This appointment can no longer be changed.');
                if($p['status']==='Confirmed') {
                    $slot=DB::table('tbl_doctor_schedule_slots')->where('slot_id',$a->slot_id)->lockForUpdate()->first();
                    if(!$slot || !in_array($slot->status,['Booked','Available'],true)) throw new \RuntimeException('Schedule slot is not available.');
                    if($slot->status==='Available') DB::table('tbl_doctor_schedule_slots')->where('slot_id',$slot->slot_id)->update(['status'=>'Booked','updated_at'=>now()]);
                } else {
                    DB::table('tbl_doctor_schedule_slots')->where('slot_id',$a->slot_id)->where('status','Booked')->update(['status'=>'Available','updated_at'=>now()]);
                }
                DB::table('tbl_appointments')->where('appointment_id',$a->appointment_id)->update(['status'=>$p['status'],'remarks'=>$p['remarks']??$a->remarks,'updated_at'=>now()]);
            });
            return $this->result(true,'Appointment status updated.');
        } catch(Throwable $e) { return $this->result(false,$e->getMessage()); }
    }

    public function getPatients()
    {
        $this->authorizeStaff();
        try {
            $p=Helpers::post(); $s=trim($p['search']??'');
            $q=DB::table('tbl_child_profiles as c')->join('tbl_users as u','u.user_id','=','c.user_id')
                ->select('c.*','u.fullname as parent_name','u.phone_number as parent_phone','u.email as parent_email')->where('c.status','Active');
            if($s!=='') $q->where(function($w) use($s) {$w->where('c.first_name','like',"%$s%")->orWhere('c.last_name','like',"%$s%")->orWhere('u.fullname','like',"%$s%")->orWhere('u.phone_number','like',"%$s%");});
            return $this->result(true,'Patients loaded.',['patients'=>$q->orderBy('c.last_name')->limit(500)->get()]);
        } catch(Throwable $e) { Log::error($e->getMessage()); return $this->result(false,'Unable to load patients.'); }
    }

    public function getServices()
    {
        $this->authorizeStaff();
        try {
            $rows=DB::table('tbl_consultation_services as s')->join('tbl_consultations as c','c.consultation_id','=','s.consultation_id')
                ->join('tbl_appointments as a','a.appointment_id','=','c.appointment_id')->join('tbl_child_profiles as ch','ch.child_id','=','c.child_id')
                ->select('s.*','a.appointment_number','ch.first_name','ch.last_name')->orderByDesc('s.created_at')->limit(300)->get();
            return $this->result(true,'Services loaded.',['services'=>$rows]);
        } catch(Throwable $e) { Log::error($e->getMessage()); return $this->result(false,'Unable to load services.'); }
    }

    public function updateServiceStatus()
    {
        $this->authorizeStaff(); $p=Helpers::post();
        $v=Validator::make($p,['consultation_service_id'=>'required|integer|min:1','status'=>'required|in:Requested,Completed,Cancelled']);
        if($v->fails()) return $this->result(false,$v->errors()->first());
        $s=DB::table('tbl_consultation_services')->where('consultation_service_id',(int)$p['consultation_service_id'])->first();
        if(!$s) return $this->result(false,'Service not found.');
        if(!in_array($s->status,['Recommended','Requested'],true)) return $this->result(false,'This service is already finalized.');
        if($s->status==='Recommended' && $p['status']==='Completed') return $this->result(false,'Mark the service as Requested first.');
        DB::table('tbl_consultation_services')->where('consultation_service_id',$s->consultation_service_id)->update(['status'=>$p['status'],'updated_at'=>now()]);
        return $this->result(true,'Service status updated.');
    }

    public function getBilling()
    {
        $this->authorizeStaff();
        try {
            $rows=DB::table('tbl_billing as b')->join('tbl_child_profiles as c','c.child_id','=','b.child_id')
                ->join('tbl_users as u','u.user_id','=','b.user_id')
                ->leftJoin(DB::raw('(SELECT billing_id,SUM(amount_paid) paid FROM tbl_payments WHERE status="Posted" GROUP BY billing_id) p'),'p.billing_id','=','b.billing_id')
                ->select('b.*','c.first_name','c.last_name','u.fullname as parent_name',DB::raw('COALESCE(p.paid,0) amount_paid'),DB::raw('(b.total_amount-COALESCE(p.paid,0)) balance'))
                ->orderByDesc('b.billing_date')->limit(500)->get();
            return $this->result(true,'Billing loaded.',['billing'=>$rows]);
        } catch(Throwable $e) { Log::error($e->getMessage()); return $this->result(false,'Unable to load billing.'); }
    }

    public function recordPayment()
    {
        $this->authorizeStaff(); $p=Helpers::post();
        $v=Validator::make($p,['billing_id'=>'required|integer|min:1','amount_paid'=>'required|numeric|gt:0','payment_method'=>'required|string|max:50','payment_reference'=>'nullable|string|max:100','remarks'=>'nullable|string']);
        if($v->fails()) return $this->result(false,$v->errors()->first());
        try {
            DB::transaction(function() use($p) {
                $b=DB::table('tbl_billing')->where('billing_id',(int)$p['billing_id'])->lockForUpdate()->first();
                if(!$b || $b->status==='Cancelled') throw new \RuntimeException('Invoice not found or cancelled.');
                $paid=(float)DB::table('tbl_payments')->where('billing_id',$b->billing_id)->where('status','Posted')->sum('amount_paid');
                $amount=round((float)$p['amount_paid'],2); $balance=round((float)$b->total_amount-$paid,2);
                if($amount>$balance) throw new \RuntimeException('Payment exceeds remaining balance.');
                DB::table('tbl_payments')->insert(['billing_id'=>$b->billing_id,'payment_reference'=>$p['payment_reference']??null,'amount_paid'=>$amount,
                    'payment_method'=>$p['payment_method'],'payment_date'=>now(),'status'=>'Posted','remarks'=>$p['remarks']??null,
                    'received_by'=>(int)$this->session['user_id'],'created_at'=>now()]);
                DB::table('tbl_billing')->where('billing_id',$b->billing_id)->update(['status'=>($paid+$amount)>=(float)$b->total_amount?'Paid':'Partially Paid','updated_at'=>now()]);
            });
            return $this->result(true,'Payment recorded.');
        } catch(Throwable $e) { return $this->result(false,$e->getMessage()); }
    }

    public function getReports()
    {
        $this->authorizeStaff(); $p=Helpers::post(); $from=$p['date_from']??date('Y-m-01'); $to=$p['date_to']??date('Y-m-d');
        if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$from) || !preg_match('/^\d{4}-\d{2}-\d{2}$/',$to) || $from>$to) return $this->result(false,'Invalid date range.');
        try {
            $appointments=DB::table('tbl_appointments')->whereBetween('appointment_date',[$from,$to])->select('status',DB::raw('COUNT(*) total'))->groupBy('status')->get();
            $collections=DB::table('tbl_payments')->where('status','Posted')->whereBetween(DB::raw('DATE(payment_date)'),[$from,$to])
                ->select(DB::raw('DATE(payment_date) payment_day'),DB::raw('SUM(amount_paid) total'))->groupBy(DB::raw('DATE(payment_date)'))->orderBy('payment_day')->get();
            $total=DB::table('tbl_payments')->where('status','Posted')->whereBetween(DB::raw('DATE(payment_date)'),[$from,$to])->sum('amount_paid');
            return $this->result(true,'Reports loaded.',['appointments'=>$appointments,'collections'=>$collections,'total_collections'=>$total]);
        } catch(Throwable $e) { Log::error($e->getMessage()); return $this->result(false,'Unable to generate report.'); }
    }
}
