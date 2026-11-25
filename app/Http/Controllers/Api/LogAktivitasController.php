<?php

namespace App\Http\Controllers\Api;

use App\Models\LogAktivitas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LogAktivitasController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $logs = LogAktivitas::with('user:id,name,email,role')
            ->orderByDesc('waktu_aktivitas')
            ->paginate($request->integer('per_page', 25));

        return $this->successResponse($logs, 'Log aktivitas berhasil diambil.');
    }
}
