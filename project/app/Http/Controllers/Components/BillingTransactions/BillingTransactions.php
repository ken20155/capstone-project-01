<?php

namespace App\Http\Controllers\Components\BillingTransactions;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class BillingTransactions
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('BillingTransactions');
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
        $content = view('pages.billing-transactions', $data)->render();
        $data['body_content'] = $content;
        return $data;
    }

    public static function js()
    {
        return ['js/billing-transactions'];
    }


    public function getBillingRecords()
    {
        $this->authorizeAdmin();
        $status = request()->input('status');
        $from = request()->input('date_from');
        $to = request()->input('date_to');

        $query = DB::table('tbl_billing as b')
            ->leftJoin('tbl_child_profiles as c','c.child_id','=','b.child_id')
            ->leftJoin('tbl_users as p','p.user_id','=','b.user_id')
            ->leftJoin('tbl_consultations as co','co.consultation_id','=','b.consultation_id')
            ->leftJoin('tbl_users as d','d.user_id','=','co.doctor_id')
            ->leftJoin('tbl_payments as pay', function($join) {
                $join->on('pay.billing_id','=','b.billing_id')->where('pay.status','=','Posted');
            })
            ->select('b.billing_id','b.invoice_number','b.billing_date','b.due_date','b.subtotal','b.discount_amount','b.total_amount','b.status',
                'c.first_name as child_first_name','c.last_name as child_last_name','p.fullname as parent_name','d.fullname as doctor_name',
                DB::raw("COALESCE(SUM(pay.amount_paid),0) as amount_paid"),
                DB::raw("GREATEST(b.total_amount-COALESCE(SUM(pay.amount_paid),0),0) as balance"))
            ->groupBy('b.billing_id','b.invoice_number','b.billing_date','b.due_date','b.subtotal','b.discount_amount','b.total_amount','b.status',
                'c.first_name','c.last_name','p.fullname','d.fullname');
        if ($status) $query->where('b.status',$status);
        if ($from) $query->whereDate('b.billing_date','>=',$from);
        if ($to) $query->whereDate('b.billing_date','<=',$to);

        $records = $query->orderByDesc('b.billing_date')->paginate(25);
        $totals = DB::table('tbl_billing')->selectRaw('COUNT(*) as invoice_count, COALESCE(SUM(total_amount),0) as billed_total')
            ->first();
        $payments = DB::table('tbl_payments')->where('status','Posted')->sum('amount_paid');
        return response()->json(['success'=>true,'records'=>$records,'totals'=>$totals,'total_collected'=>(float)$payments]);
    }

    public function getBillingDetails()
    {
        $this->authorizeAdmin();
        $billingId = (int) request()->input('billing_id');
        $invoice = DB::table('tbl_billing')->where('billing_id',$billingId)->first();
        if (!$invoice) return response()->json(['success'=>false,'message'=>'Invoice not found.'],404);
        $items = DB::table('tbl_billing_items')->where('billing_id',$billingId)->get();
        $payments = DB::table('tbl_payments as p')->leftJoin('tbl_users as u','u.user_id','=','p.received_by')
            ->where('p.billing_id',$billingId)->select('p.*','u.fullname as received_by_name')->orderByDesc('p.payment_date')->get();
        return response()->json(['success'=>true,'invoice'=>$invoice,'items'=>$items,'payments'=>$payments]);
    }

}
