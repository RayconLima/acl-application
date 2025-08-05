<?php

namespace App\Http\Controllers;

use App\Exceptions\UserNotFoundException;
use App\Http\Requests\PermissionUser\SyncPermissionsOfUser;
use App\Http\Resources\PermissionResource;
use App\Repositories\UserRepository;
use Illuminate\Http\Response;

class PermissionUserController extends Controller
{
    public function __construct(private UserRepository $userRepository)
    {
        $this->middleware(['auth:sanctum', 'acl']);
    }

    public function syncPermissionOfUser(string $id, SyncPermissionsOfUser $request)
    {
        $response = $this->userRepository->syncPermissions($id, $request->permissions);

        if(!$response) {
            throw new UserNotFoundException();
        }

        return response()->json(['message' => 'ok'], Response::HTTP_OK);
    }

    public function getPermissionsOfUser(string $id)
    {
        if(!$this->userRepository->findById($id)) {
            throw new UserNotFoundException();
        }

        $permissions = $this->userRepository->getPermissionsByUserId($id);
        return PermissionResource::collection($permissions);
    }
}
