<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    /**
     * GET /api/v1/services
     * Return all services (used by bot/frontend).
     */
    public function index(): JsonResponse
    {
        $services = Service::select('id', 'name', 'duration', 'price')->get();

        return response()->json([
            'data' => $services,
        ]);
    }
}