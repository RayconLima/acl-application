<?php

namespace App\Repositories;

use App\Models\Permission;
use App\DTO\Permission\{CreatePermissionDTO, UpdatePermissionDTO};
use Illuminate\Pagination\LengthAwarePaginator;

class PermissionRepository
{
    public function __construct(protected Permission $permission){}

    public function getPaginate(int $totalPerPage = 15, int $page = 1, string $filter = ''): LengthAwarePaginator
    {
        return $this->permission->where(function ($query) use ($filter) {
            if ($filter !== '') {
                $query->where('name', 'LIKE', "%{$filter}%");
            }
        })->paginate($totalPerPage, ['*'], 'page', $page);
    }

    public function createNew(CreatePermissionDTO $dto)
    {
        $permission = $this->permission->create((array) $dto);
        return $permission;
    }

    public function findById(string $id): ?Permission
    {
        return $this->permission->find($id);
    }

    public function update(UpdatePermissionDTO $dto)
    {
        if(!$permission = $this->findById($dto->id)) {
            return false;
        }

        $data = (array) $dto;        
        return $permission->update($data);
    }

    public function delete(string $id): bool
    {
        if(!$permission = $this->findById($id)) {
            return false;
        }

        return $permission->delete();
    }
}