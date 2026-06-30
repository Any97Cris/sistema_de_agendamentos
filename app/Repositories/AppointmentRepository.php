<?php

namespace App\Repositories;

use App\Models\Appointment;
use App\Repositories\Contracts\AppointmentRepositoryInterface;
use Illuminate\Support\Collection;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    public function all(?int $attendantId = null): Collection
    {
        return Appointment::with('attendant')
            ->when($attendantId, fn ($q) => $q->where('attendant_id', $attendantId))
            ->orderBy('scheduled_at')
            ->get();
    }

    public function findById(int $id): ?Appointment
    {
        return Appointment::with('attendant')->find($id);
    }

    public function create(array $data): Appointment
    {
        return Appointment::create($data);
    }

    public function cancel(int $id): Appointment
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'cancelled']);

        return $appointment->fresh();
    }

    public function findScheduledByAttendantAndDate(int $attendantId, string $date): Collection
    {
        return Appointment::where('attendant_id', $attendantId)
            ->where('status', 'scheduled')
            ->whereDate('scheduled_at', $date)
            ->get();
    }
}
