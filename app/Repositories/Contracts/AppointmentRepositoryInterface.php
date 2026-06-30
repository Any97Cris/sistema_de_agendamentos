<?php

namespace App\Repositories\Contracts;

use App\Models\Appointment;
use Illuminate\Support\Collection;

interface AppointmentRepositoryInterface
{
    public function all(?int $attendantId = null): Collection;

    public function findById(int $id): ?Appointment;

    public function create(array $data): Appointment;

    public function cancel(int $id): Appointment;

    public function findScheduledByAttendantAndDate(int $attendantId, string $date): Collection;
}
