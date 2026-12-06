<?php

namespace App\Http\Controllers\Components\AuditLogs;

use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class AuditLogs
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('AuditLogs');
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
        $content = view('pages.audit-logs', $data)->render();
        $data['body_content'] = $content;
        return $data;
    }

    public static function js()
    {
        return ['js/audit-logs'];
    }


    public function getAuditLogs()
    {
        $this->authorizeAdmin();

        // The supplied database dump has no audit/activity log table.
        // Do not fabricate historical events from created_at/updated_at fields.
        return response()->json([
            'success' => true,
            'available' => false,
            'logs' => [],
            'message' => 'No audit log table exists in the current database. Add an audit log table and write activity events before this module can display audit history.'
        ]);
    }

}
