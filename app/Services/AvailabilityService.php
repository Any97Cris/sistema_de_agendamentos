<?php

namespace App\Services;

use App\Models\Availability;
use App\Repositories\Contracts\AppointmentRepositoryInterface;
use App\Repositories\Contracts\AvailabilityRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AvailabilityService
{
    public function __construct(
        private readonly AvailabilityRepositoryInterface $availabilityRepository,
        private readonly AppointmentRepositoryInterface $appointmentRepository,
    ) {}

    public function getAll(?int $attendantId = null): Collection
    {
        return $this->availabilityRepository->all($attendantId);
    }

    public function create(array $data): Availability
    {
        return $this->availabilityRepository->create($data);
    }

    public function update(int $id, array $data): Availability
    {
        return $this->availabilityRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->availabilityRepository->delete($id);
    }

    public function getAvailableSlots(int $attendantId, string $date): array
    {
        $carbon    = Carbon::parse($date);
        $dayOfWeek = $carbon->dayOfWeek;

        $availabilities = $this->availabilityRepository
            ->findByAttendantAndDay($attendantId, $dayOfWeek);

        if ($availabilities->isEmpty()) {
            return [];
        }

        $bookedTimes = $this->appointmentRepository
            ->findScheduledByAttendantAndDate($attendantId, $date)
            ->map(fn ($appt) => Carbon::parse($appt->scheduled_at)->format('H:i'))
            ->toArray();

        $slots = [];

        foreach ($availabilities as $availability) {
            $cursor = Carbon::parse($availability->start_time);
            $end    = Carbon::parse($availability->end_time);

            while ($cursor->copy()->addHour()->lte($end)) {
                $slots[] = $cursor->format('H:i');
                $cursor->addHour();
            }
        }

        return array_values(array_diff($slots, $bookedTimes));
    }
}
