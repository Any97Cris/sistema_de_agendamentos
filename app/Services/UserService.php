<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function getAll(): Collection
    {
        return $this->userRepository->all();
    }

    public function create(array $data): User
    {
        $data['password'] = Hash::make($data['password']);

        return $this->userRepository->create($data);
    }

    public function update(int $id, array $data, User $authUser): User
    {
        if ($authUser->role !== UserRole::Admin && $authUser->id !== $id) {
            throw new AuthorizationException('Você só pode editar o seu próprio perfil.');
        }

        if ($authUser->role !== UserRole::Admin) {
            unset($data['role']);
        }

        return $this->userRepository->update($id, $data);
    }

    public function delete(int $id, User $authUser): bool
    {
        if ($authUser->id === $id) {
            throw new \RuntimeException('Você não pode excluir a si mesmo.');
        }

        return $this->userRepository->delete($id);
    }
}
