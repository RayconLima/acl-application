<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Repositories\UserRepository;
use App\Http\Resources\UserResource;
use Illuminate\Http\{Response, Request};
use App\Exceptions\UserNotFoundException;
use Illuminate\Validation\ValidationException;
use App\DTO\User\{CreateUserDTO, UpdateUserDTO};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Requests\User\{StoreUserRequest, UpdateUserRequest};

class UserController extends Controller
{
    public function __construct(private UserRepository $userRepository)
    {
        $this->middleware(['auth:sanctum', 'acl']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = $this->userRepository->getPaginate(
            totalPerPage: $request->per_page ?? 15,
            page: $request->page ?? 1,
            filter: $request->get('filter', ''),
        );
        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $user   = $this->userRepository->createNew(new CreateUserDTO(...$request->validated()));
        return UserResource::make($user);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        if (!$user = $this->userRepository->findById($id, ['permissions'])) {
            throw new UserNotFoundException();
        }
        return UserResource::make($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        try {
            $data = [$user->id, ...$request->validated()];
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $response = $this->userRepository->update(new UpdateUserDTO(...$data));

        if (!$response) {
            throw new UserNotFoundException();
        }
        return response()->json(['message' => 'user updated with success'], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!$user = $this->userRepository->delete($id)) {
            throw new UserNotFoundException();
        }
        return response()->json([], Response::HTTP_NO_CONTENT);
    }
}
