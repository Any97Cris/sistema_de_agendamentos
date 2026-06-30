<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private readonly UserService $userService) {}

    public function index(): JsonResponse
    {
        return ApiResponse::success($this->userService->getAll());
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->validated());

        return ApiResponse::created($user);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $user = app(\App\Repositories\Contracts\UserRepositoryInterface::class)->findById($id);

            if (! $user) {
                return ApiResponse::notFound('Usuário não encontrado.');
            }

            return ApiResponse::success($user);
        } catch (ModelNotFoundException) {
            return ApiResponse::notFound('Usuário não encontrado.');
        }
    }

    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        try {
            $user = $this->userService->update($id, $request->validated(), $request->user());

            return ApiResponse::success($user, 'Usuário atualizado com sucesso.');
        } catch (AuthorizationException $e) {
            return ApiResponse::forbidden($e->getMessage());
        } catch (ModelNotFoundException) {
            return ApiResponse::notFound('Usuário não encontrado.');
        }
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        try {
            $this->userService->delete($id, $request->user());

            return ApiResponse::success(null, 'Usuário excluído com sucesso.');
        } catch (\RuntimeException $e) {
            return ApiResponse::error($e->getMessage(), 400);
        } catch (ModelNotFoundException) {
            return ApiResponse::notFound('Usuário não encontrado.');
        }
    }
}
