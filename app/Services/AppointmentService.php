<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\User;
use App\Repositories\Contracts\AppointmentRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AppointmentService
{
    public function __construct(
        private readonly AppointmentRepositoryInterface $appointmentRepository,
        private readonly AvailabilityService $availabilityService,
    ) {}

    public function getAll(User $authUser): Collection
    {
        $attendantId = $authUser->role === UserRole::Attendant
            ? $authUser->id
            : null;

        return $this->appointmentRepository->all($attendantId);
    }

    public function create(array $data): Appointment
    {
        $scheduledAt  = Carbon::parse($data['scheduled_at']);
        $date         = $scheduledAt->format('Y-m-d');
        $requestedHHI = $scheduledAt->format('H:i');
        $attendantId  = (int) $data['attendant_id'];

        $availableSlots = $this->availabilityService->getAvailableSlots($attendantId, $date);

        if (! in_array($requestedHHI, $availableSlots, true)) {
            throw new \RuntimeException(
                "O horário {$requestedHHI} não está disponível para a data {$date}."
            );
        }

        return $this->appointmentRepository->create($data);
    }

    public function cancel(int $id): Appointment
    {
        return $this->appointmentRepository->cancel($id);
    }
}
