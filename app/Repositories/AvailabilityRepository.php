<?php

namespace App\Repositories;

use App\Models\Availability;
use App\Repositories\Contracts\AvailabilityRepositoryInterface;
use Illuminate\Support\Collection;

class AvailabilityRepository implements AvailabilityRepositoryInterface
{
    public function all(?int $attendantId = null): Collection
    {
        return Availability::with('attendant')
            ->when($attendantId, fn ($q) => $q->where('user_id', $attendantId))
            ->get();
    }

    public function findById(int $id): ?Availability
    {
        return Availability::with('attendant')->find($id);
    }

    public function create(array $data): Availability
    {
        return Availability::create($data);
    }

    public function update(int $id, array $data): Availability
    {
        $availability = Availability::findOrFail($id);
        $availability->update($data);

        return $availability->fresh();
    }

    public function delete(int $id): bool
    {
        return Availability::findOrFail($id)->delete();
    }

    public function findByAttendantAndDay(int $attendantId, int $dayOfWeek): Collection
    {
        return Availability::where('user_id', $attendantId)
            ->where('day_of_week', $dayOfWeek)
            ->where('active', true)
            ->orderBy('start_time')
            ->get();
    }
}
