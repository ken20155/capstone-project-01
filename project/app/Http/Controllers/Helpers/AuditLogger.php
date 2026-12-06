<?php

namespace App\Http\Controllers\Helpers;

use Illuminate\Support\Facades\DB;
use Throwable;

class AuditLogger
{
    public static function log($data = [])
    {
        try {
            $session = session('session', []);

            DB::table('tbl_audit_logs')->insert([
                'user_id' => $data['user_id']
                    ?? ($session['user_id'] ?? null),

                'action' => $data['action'] ?? 'UNKNOWN',
                'module' => $data['module'] ?? 'System',
                'description' => $data['description'] ?? null,
                'record_id' => $data['record_id'] ?? null,

                'old_values' => isset($data['old_values'])
                    ? json_encode($data['old_values'])
                    : null,

                'new_values' => isset($data['new_values'])
                    ? json_encode($data['new_values'])
                    : null,

                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

        } catch (Throwable $e) {
            // Do not interrupt the main application operation.
            report($e);
        }
    }
}
