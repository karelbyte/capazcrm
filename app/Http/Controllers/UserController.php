<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\UserType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $users = User::query()
            ->with(['roles:id,name', 'userTypes:id,name', 'profile:id,user_id,can_access_system'])
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($innerQuery) use ($search): void {
                    $innerQuery
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->through(function (User $user): array {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'can_access_system' => $user->canAccessSystem(),
                    'roles' => $user->roles->map(fn (Role $role): array => [
                        'id' => $role->id,
                        'name' => $role->name,
                    ])->values(),
                    'user_types' => $user->userTypes->map(fn (UserType $userType): array => [
                        'id' => $userType->id,
                        'name' => $userType->name,
                    ])->values(),
                ];
            });

        return Inertia::render('users/index', [
            'users' => $users,
            'filters' => [
                'search' => $request->string('search')->toString(),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('users/create', [
            'roles' => Role::query()
                ->orderBy('name')
                ->get(['id', 'name']),
            'userTypes' => UserType::query()
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $user->roles()->sync($validated['role_ids'] ?? []);
        $user->userTypes()->sync($validated['user_type_ids'] ?? []);
        $user->profile()->updateOrCreate([], [
            'can_access_system' => (bool) ($validated['can_access_system'] ?? false),
            'notes' => $validated['notes'] ?? null,
        ]);

        return to_route('users.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): never
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): Response
    {
        $user->load(['roles:id,name', 'userTypes:id,name', 'profile:id,user_id,can_access_system,notes']);

        return Inertia::render('users/edit', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'can_access_system' => $user->canAccessSystem(),
                'notes' => $user->profile?->notes,
                'role_ids' => $user->roles->pluck('id')->values(),
                'user_type_ids' => $user->userTypes->pluck('id')->values(),
            ],
            'roles' => Role::query()
                ->orderBy('name')
                ->get(['id', 'name']),
            'userTypes' => UserType::query()
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $attributes['password'] = $validated['password'];
        }

        $user->update($attributes);
        $user->roles()->sync($validated['role_ids'] ?? []);
        $user->userTypes()->sync($validated['user_type_ids'] ?? []);
        $user->profile()->updateOrCreate([], [
            'can_access_system' => (bool) ($validated['can_access_system'] ?? false),
            'notes' => $validated['notes'] ?? null,
        ]);

        return to_route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->withErrors([
                'user' => 'No puedes eliminar tu propio usuario.',
            ]);
        }

        $user->delete();

        return to_route('users.index');
    }
}
