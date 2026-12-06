<?php

namespace App\Http\Controllers\Components\AdminDashboard;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Throwable;

class AdminDashboard
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('AdminDashboard');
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
        // $sms = [
        //     'action' => '/sms_messages',
        //     'recipient' => '09361776112',
        //     'content' => 'application testing'
        // ]; 
        // $res = Helpers::smsSenderV3($sms);
        // dd($res);
        $this->authorizeAdmin();
        $data = [];
        $params_url = Helpers::allr();
        $content = view('pages.admin-dashboard', $data)->render();
        $data['body_content'] = $content;
        return $data;
    }

    public static function js()
    {
        return ['js/admin-dashboard'];
    }

    public function getDashboardSummary()
    {
        $this->authorizeAdmin();

        try {
            $today = date('Y-m-d');
            $year = (int) date('Y');
            $lastYear = $year - 1;

            $summary = [
                'appointments_today' => DB::table('tbl_appointments')->whereDate('appointment_date', $today)->count(),
                'pending_appointments' => DB::table('tbl_appointments')->where('status', 'Pending')->count(),
                'confirmed_appointments' => DB::table('tbl_appointments')->where('status', 'Confirmed')->count(),
                'completed_appointments' => DB::table('tbl_appointments')->where('status', 'Completed')->count(),
                'total_patients' => DB::table('tbl_child_profiles')->where('status', 'Active')->count(),
                'total_doctors' => DB::table('tbl_users')->where('user_role', 2)->where('deleted', 0)->where('status', 'ACTIVE')->count(),
                'unpaid_invoices' => DB::table('tbl_billing')->whereIn('status', ['Unpaid', 'Partially Paid'])->count(),
                'today_collections' => (float) DB::table('tbl_payments')->where('status', 'Posted')->whereDate('payment_date', $today)->sum('amount_paid'),
                'total_outstanding' => (float) DB::table('tbl_billing')->whereIn('status', ['Unpaid', 'Partially Paid'])->sum('total_amount')
                    - (float) DB::table('tbl_payments as p')
                        ->join('tbl_billing as b', 'b.billing_id', '=', 'p.billing_id')
                        ->where('p.status', 'Posted')
                        ->whereIn('b.status', ['Unpaid', 'Partially Paid'])
                        ->sum('p.amount_paid')
            ];

            $recentAppointments = DB::table('tbl_appointments as a')
                ->leftJoin('tbl_child_profiles as c', 'c.child_id', '=', 'a.child_id')
                ->leftJoin('tbl_users as d', 'd.user_id', '=', 'a.doctor_id')
                ->select(
                    'a.appointment_id', 'a.appointment_number', 'a.appointment_date',
                    'a.start_time', 'a.end_time', 'a.status',
                    DB::raw("TRIM(CONCAT(COALESCE(c.first_name,''),' ',COALESCE(c.last_name,''))) as patient_name"),
                    'd.fullname as doctor_name'
                )
                ->orderByDesc('a.appointment_date')
                ->orderByDesc('a.start_time')
                ->limit(8)
                ->get();

            // Monthly completed and cancelled appointment counts for the current year.
            $appointmentRows = DB::table('tbl_appointments')
                ->selectRaw('MONTH(appointment_date) as month_number, status, COUNT(*) as total')
                ->whereYear('appointment_date', $year)
                ->whereIn('status', ['Completed', 'Cancelled'])
                ->groupByRaw('MONTH(appointment_date), status')
                ->get();

            $completedByMonth = array_fill(0, 12, 0);
            $cancelledByMonth = array_fill(0, 12, 0);

            foreach ($appointmentRows as $row) {
                $index = ((int) $row->month_number) - 1;
                if ($index >= 0 && $index < 12) {
                    if ($row->status === 'Completed') {
                        $completedByMonth[$index] = (int) $row->total;
                    } elseif ($row->status === 'Cancelled') {
                        $cancelledByMonth[$index] = (int) $row->total;
                    }
                }
            }

            // Monthly posted payment collections: current year versus previous year.
            $revenueRows = DB::table('tbl_payments')
                ->selectRaw('YEAR(payment_date) as payment_year, MONTH(payment_date) as month_number, SUM(amount_paid) as total')
                ->where('status', 'Posted')
                ->whereBetween('payment_date', [$lastYear . '-01-01', $year . '-12-31'])
                ->groupByRaw('YEAR(payment_date), MONTH(payment_date)')
                ->get();

            $currentYearRevenue = array_fill(0, 12, 0);
            $lastYearRevenue = array_fill(0, 12, 0);

            foreach ($revenueRows as $row) {
                $index = ((int) $row->month_number) - 1;
                if ($index >= 0 && $index < 12) {
                    if ((int) $row->payment_year === $year) {
                        $currentYearRevenue[$index] = (float) $row->total;
                    } elseif ((int) $row->payment_year === $lastYear) {
                        $lastYearRevenue[$index] = (float) $row->total;
                    }
                }
            }

            // Top services are ranked by total quantity on completed consultations.
            $topServices = DB::table('tbl_consultation_services as cs')
                ->join('tbl_consultations as c', 'c.consultation_id', '=', 'cs.consultation_id')
                ->select('cs.service_name', DB::raw('SUM(cs.quantity) as total_availed'))
                ->where('c.status', 'Completed')
                ->where('cs.status', 'Completed')
                ->whereNotNull('cs.service_name')
                ->where('cs.service_name', '<>', '')
                ->groupBy('cs.service_name')
                ->orderByDesc('total_availed')
                ->limit(3)
                ->get();

            $recentServices = [
                'labels' => $topServices->pluck('service_name')->values(),
                'series' => $topServices->pluck('total_availed')->map(function ($value) {
                    return (int) $value;
                })->values()
            ];

            return response()->json([
                'success' => true,
                'summary' => $summary,
                'recent_appointments' => $recentAppointments,
                'charts' => [
                    'year' => $year,
                    'last_year' => $lastYear,
                    'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    'appointments' => [
                        'completed' => $completedByMonth,
                        'cancelled' => $cancelledByMonth
                    ],
                    'revenue' => [
                        'current_year' => $currentYearRevenue,
                        'last_year' => $lastYearRevenue
                    ],
                    'top_services' => $recentServices
                ]
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to load dashboard summary.'
            ], 500);
        }
    }
}

