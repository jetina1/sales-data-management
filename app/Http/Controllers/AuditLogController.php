<?php

namespace App\Http\Controllers;

use App\Repositories\Eloquent\AuditLogRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function __construct(protected AuditLogRepository $repository) {}

    public function index(Request $request): View
    {
        $this->authorize('view-audit-logs');

        $logs = $this->repository->paginate(25, $request->only([
            'action', 'user_id', 'date_from', 'date_to',
        ]));

        return view('audit-logs.index', [
            'logs' => $logs,
            'filters' => $request->all(),
        ]);
    }
}
