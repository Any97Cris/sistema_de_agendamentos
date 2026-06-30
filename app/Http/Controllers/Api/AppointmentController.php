<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\StoreAppointmentRequest;
use App\Services\AppointmentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct(private readonly AppointmentService $appointmentService) {}

    public function index(Request $request): JsonResponse
    {
        return ApiResponse::success($this->appointmentService->getAll($request->user()));
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        try {
            $appointment = $this->appointmentService->create($request->validated());

            return ApiResponse::created($appointment->load('attendant'));
        } catch (\RuntimeException $e) {
            return ApiResponse::error($e->getMessage(), 422);
        }
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        try {
            $appointment = $this->appointmentService->cancel($id);

            return ApiResponse::success($appointment, 'Agendamento cancelado com sucesso.');
        } catch (ModelNotFoundException) {
            return ApiResponse::notFound('Agendamento não encontrado.');
        }
    }
}
