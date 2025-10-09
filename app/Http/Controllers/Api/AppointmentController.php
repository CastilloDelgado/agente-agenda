<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    /**
     * POST /api/v1/appointments
     * Expected payload:
     * {
     *   "whatsapp_number": "+5215512345678",
     *   "service_id": 1,
     *   "branch_id": 1,
     *   "agent_id": 1,
     *   "scheduled_at": "2025-10-10 14:30:00",
     *   "notes": "optional"
     * }
     */
    public function store(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'whatsapp_number' => ['required', 'string'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'agent_id' => ['nullable', 'integer', 'exists:agents,id'],
            'scheduled_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $appointment = Appointment::create([
            'whatsapp_number' => $payload['whatsapp_number'],
            'service_id' => $payload['service_id'],
            'branch_id' => $payload['branch_id'],
            'agent_id' => $payload['agent_id'] ?? null,
            'scheduled_at' => $payload['scheduled_at'],
            'notes' => $payload['notes'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Appointment created',
            'data' => $appointment,
        ], 201);
    }
}