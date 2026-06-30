<?php

namespace App\Repositories\Contracts;

use App\Models\Availability;
use Illuminate\Support\Collection;

interface AvailabilityRepositoryInterface
{
    public function all(?int $attendantId = null): Collection;

    public function findById(int $id): ?Availability;

    public function create(array $data): Availability;

    public function update(int $id, array $data): Availability;

    public function delete(int $id): bool;

    public function findByAttendantAndDay(int $attendantId, int $dayOfWeek): Collection;
}
