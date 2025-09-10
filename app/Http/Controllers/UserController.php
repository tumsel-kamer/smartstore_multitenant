<?php

namespace App\Services;
use App\Models\User;
use Illuminate\Support\Arr;

/** This new service provides a clean, centralized API for all user-related actions. Now, your `UsersController` can be simplified to call these service methods, making your controller lean and focused on handling HTTP requests and responses.
*  For example, your `store` method in `UsersController` could look like this: 
**/
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\UserService;
use App\Http\Requests\StoreUserRequest; // Assuming you have a Form Request

class UsersController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $user = $this->userService->createUser($request->validated());
            return redirect()->route('admin.users.show', $user->id)
                             ->with('success', 'Utilisateur créé avec succès.');
        } catch (\Throwable $e) {
            Log::error('Failed to create user: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la création de l\'utilisateur.');
        }
    }

    // ... other controller methods
}



/* [PROMPT_SUGGESTION]Refactor the `UsersController` to use the new `UserService` for all its actions.[/PROMPT_SUGGESTION]
[PROMPT_SUGGESTION]Can you add a method to the `UserService` to handle user deletion and soft-deletion?[/PROMPT_SUGGESTION] */

