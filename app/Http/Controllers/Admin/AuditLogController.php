<?php

namespace App\Http\Controllers\Admin;

use App\Models\AuditLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:audit.read')->only(['index']);
        $this->middleware('permission:audit.export')->only(['exportCsv']);
    }

    public function index(Request $request): View
    {
        $query = AuditLog::query()->with('user');

        if ($request->filled('action')) {
            $query->where('action', (string) $request->input('action'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', (int) $request->input('user_id'));
        }

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', (string) $request->input('date_from').' 00:00:00');
        }

        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', (string) $request->input('date_to').' 23:59:59');
        }

        if ($request->filled('q')) {
            $q = '%'.(string) $request->input('q').'%';
            $query->where(function ($sub) use ($q): void {
                $sub->where('url', 'like', $q)
                    ->orWhere('ip_address', 'like', $q)
                    ->orWhere('request_id', 'like', $q);
            });
        }

        $logs = $query->latest('created_at')->paginate(25)->withQueryString();
        $actions = AuditLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');

        return view('admin.audit.index', compact('logs', 'actions'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = AuditLog::query()->with('user');

        if ($request->filled('action')) {
            $query->where('action', (string) $request->input('action'));
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', (int) $request->input('user_id'));
        }
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', (string) $request->input('date_from').' 00:00:00');
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', (string) $request->input('date_to').' 23:59:59');
        }

        $filename = 'audit-export-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        return response()->stream(function () use ($query): void {
            $handle = fopen('php://output', 'wb');
            fputcsv($handle, ['Date', 'User', 'Action', 'Auditable', 'IP', 'Method', 'URL', 'Request ID']);

            $query->orderByDesc('created_at')->chunk(500, function ($logs) use ($handle): void {
                foreach ($logs as $log) {
                    fputcsv($handle, [
                        optional($log->created_at)->format('Y-m-d H:i:s'),
                        $log->user?->email,
                        $log->action,
                        class_basename((string) $log->auditable_type).'#'.$log->auditable_id,
                        $log->ip_address,
                        $log->method,
                        $log->url,
                        $log->request_id,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
