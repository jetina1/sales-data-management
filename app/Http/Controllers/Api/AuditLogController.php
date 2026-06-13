<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Eloquent\AuditLogRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function __construct(protected AuditLogRepository $repository) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('view-audit-logs');

        return response()->json(
            $this->repository->paginate(25, $request->only([
                'action', 'user_id', 'date_from', 'date_to',
            ]))
        );
    }
}
