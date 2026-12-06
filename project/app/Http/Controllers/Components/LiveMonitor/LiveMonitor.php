<?php

namespace App\Http\Controllers\Components\LiveMonitor;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class LiveMonitor extends Controller
{
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->module = Helpers::last_segment();
        Helpers::getView('LiveMonitor');
        $this->session = Helpers::session()['session'] ?? [];
    }

    /**
     * TV Live Monitor page.
     * Only the dedicated Role 5 account can access this component.
     */
    public function defaultPage()
    {
        $this->authorizeMonitor();

        $data['body_content'] = view('pages.tv-live-monitor');
        return $data;
    }

    /**
     * Read-only queue data for the TV display.
     */
    public function getLiveQueue()
    {
        $this->authorizeMonitor();

        $today = Carbon::today()->toDateString();

        $baseQuery = DB::table('tbl_queues as q')
            ->join('tbl_appointments as a', 'a.appointment_id', '=', 'q.appointment_id')
            ->whereDate('q.queue_date', $today);

        $nowServing = (clone $baseQuery)
            ->where('q.status', 'In Consultation')
            ->orderByDesc('q.called_at')
            ->orderBy('q.queue_order')
            ->select([
                'q.queue_id',
                'q.appointment_number',
                'q.status',
                'q.called_at',
                'q.queue_order'
            ])
            ->first();

        $waiting = (clone $baseQuery)
            ->whereIn('q.status', ['Waiting', 'Pending'])
            ->orderBy('q.queue_order')
            ->orderBy('q.checked_in_at')
            ->select([
                'q.queue_id',
                'q.appointment_number',
                'q.status',
                'q.checked_in_at',
                'q.queue_order'
            ])
            ->get();

        return response()->json([
            'success' => true,
            'now_serving' => $nowServing,
            'waiting' => $waiting,
            'waiting_count' => $waiting->count(),
            'server_time' => now()->format('M d, Y h:i:s A')
        ]);
    }

    private function authorizeMonitor()
    {
        $role = (int) ($this->session['user_role'] ?? 0);

        if ($role !== 5) {
            abort(403, 'Unauthorized access to TV Live Monitor.');
        }
    }
}
