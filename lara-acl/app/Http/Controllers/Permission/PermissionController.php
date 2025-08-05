<?php

namespace App\Http\Controllers\Permission;

use Illuminate\Http\{Request, Response};
use App\Http\Controllers\Controller;
use App\Repositories\PermissionRepository;
use App\Http\Resources\PermissionResource;
use App\Exceptions\PermissionNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\DTO\Permission\{CreatePermissionDTO, UpdatePermissionDTO};
use App\Http\Requests\Permission\{StorePermissionRequest, UpdatePermissionRequest};

class PermissionController extends Controller
{
    public function __construct(private PermissionRepository $permissionRepository)
    {
        $this->middleware(['auth:sanctum']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $permissions = $this->permissionRepository->getPaginate(
            totalPerPage: $request->per_page ?? 15,
            page        : $request->page ?? 1,
            filter      : $request->get('filter', '')
        );
        return PermissionResource::collection($permissions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePermissionRequest $request)
    {
        $permission   = $this->permissionRepository->createNew(new CreatePermissionDTO(... $request->validated()));
        return PermissionResource::make($permission);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        if(!$permission = $this->permissionRepository->findById($id)) {
            throw new PermissionNotFoundException();
        }
        return PermissionResource::make($permission);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePermissionRequest $request, string $id)
    {
        $response = $this->permissionRepository->update(new UpdatePermissionDTO(... [$id, ...$request->validated()]));
        
        if(!$response) {
            throw new PermissionNotFoundException();
        }
        return response()->json(['message' => 'permission updated with success']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if(!$this->permissionRepository->delete($id)) {
            throw new PermissionNotFoundException();
        }
        return response()->json([], Response::HTTP_NO_CONTENT);
    }
}
