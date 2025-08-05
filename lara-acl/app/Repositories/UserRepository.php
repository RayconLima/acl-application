<?php

namespace App\Repositories;

use App\Models\User;
use App\DTO\User\CreateUserDTO;
use App\DTO\User\UpdateUserDTO;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository
{
    public function __construct(protected User $user)
    {
    }

    public function getPaginate(int $totalPerPage = 15, int $page = 1, string $filter = ''): LengthAwarePaginator
    {
        return $this->user->where(function ($query) use ($filter) {
            if ($filter !== '') {
                $query->where('name', 'LIKE', "%{$filter}%");
            }
        })
            ->with(['permissions'])
            ->paginate($totalPerPage, ['*'], 'page', $page);
    }

    public function createNew(CreateUserDTO $dto)
    {
        $user = $this->user->create((array) $dto);
        return $user;
    }

    public function findById(string $id, array $relations = []): ?User
    {
        return $this->user->with($relations)->find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->user->whereEmail($email)->first();
    }

    public function update(UpdateUserDTO $dto)
    {
        if (!$user = $this->findById($dto->id)) {
            return false;
        }

        $data = (array) $dto;
        unset($data['password']);
        if ($dto->password !== null) {
            $data['password'] = bcrypt($dto->password);
        }

        return $user->update($data);
    }

    public function delete(string $id): bool
    {
        if (!$user = $this->findById($id)) {
            return false;
        }

        return $user->delete();
    }

    public function syncPermissions(string $id, array $permissions): ?bool
    {
        if (!$user = $this->findById($id)) {
            return null;
        }

        $user->permissions()->sync($permissions);
        return true;
    }

    public function getPermissionsByUserId(string $id)
    {
        return $this->findById($id)->permissions()->get();
    }

    public function hasPermissions(User $user, string $permissionName)
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->permissions()->whereName($permissionName)->exists();
    }
}
