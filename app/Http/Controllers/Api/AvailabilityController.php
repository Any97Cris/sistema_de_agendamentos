<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\StoreAvailabilityRequest;
use App\Services\AvailabilityService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function __construct(private readonly AvailabilityService $availabilityService) {}

    public function index(Request $request): JsonResponse
    {
        $attendantId = $request->query('attendant_id') ? (int) $request->query('attendant_id') : null;

        return ApiResponse::success($this->availabilityService->getAll($attendantId));
    }

    public function store(StoreAvailabilityRequest $request): JsonResponse
    {
        $availability = $this->availabilityService->create($request->validated());

        return ApiResponse::created($availability->load('attendant'));
    }

    public function update(StoreAvailabilityRequest $request, int $id): JsonResponse
    {
        try {
            $availability = $this->availabilityService->update($id, $request->validated());

            return ApiResponse::success($availability->load('attendant'), 'Disponibilidade atualizada com sucesso.');
        } catch (ModelNotFoundException) {
            return ApiResponse::notFound('Disponibilidade não encontrada.');
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->availabilityService->delete($id);

            return ApiResponse::success(null, 'Disponibilidade excluída com sucesso.');
        } catch (ModelNotFoundException) {
            return ApiResponse::notFound('Disponibilidade não encontrada.');
        }
    }

    public function slots(Request $request): JsonResponse
    {
        $request->validate([
            'attendant_id' => ['required', 'integer', 'exists:users,id'],
            'date'         => ['required', 'date_format:Y-m-d'],
        ]);

        $slots = $this->availabilityService->getAvailableSlots(
            (int) $request->query('attendant_id'),
            $request->query('date')
        );

        return ApiResponse::success($slots);
    }
}
