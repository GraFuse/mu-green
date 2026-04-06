<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserStoreRequest;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = User::query()->with('department', 'userRoles')->orderByDesc('created_at');

        if ($search = $request->string('q')->toString()) {
            $q->where(function ($qq) use ($search) {
                $qq->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        $users = $q->paginate(15)->withQueryString();

        return view('pages.admin.users.index', [
            'users'           => $users,
            'createFaculties' => Department::query()->orderBy('name_th')->get(),
            'createRoles'     => Role::cases(),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.users.form', [
            'user'      => new User,
            'faculties' => Department::query()->orderBy('name_th')->get(),
            'roles'     => Role::cases(),
            'mode'      => 'create',
        ]);
    }

    public function store(UserStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);

        $roles = $data['roles'];
        unset($data['roles']);

        // Clear faculty_id if no faculty roles assigned
        if (! $this->hasFacultyRole($roles)) {
            $data['department_id'] = null;
        }

        $user = User::query()->create($data);
        $user->syncRoles($roles);

        return redirect()->route('admin.users.index')->with('success', 'สร้างผู้ใช้แล้ว');
    }

    public function edit(User $user): View
    {
        $user->load('userRoles');

        return view('pages.admin.users.form', [
            'user'      => $user,
            'faculties' => Department::query()->orderBy('name_th')->get(),
            'roles'     => Role::cases(),
            'mode'      => 'edit',
        ]);
    }

    public function update(UserUpdateRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active', true);

        $roles = $data['roles'];
        unset($data['roles']);

        if (! $this->hasFacultyRole($roles)) {
            $data['department_id'] = null;
        }

        $user->update($data);
        $user->syncRoles($roles);

        return redirect()->route('admin.users.index')->with('success', 'อัปเดตผู้ใช้แล้ว');
    }

    private function hasFacultyRole(array $roleValues): bool
    {
        $facultyRoleValues = array_map(fn (Role $r) => $r->value, Role::facultyRoles());

        return (bool) array_intersect($roleValues, $facultyRoleValues);
    }
}
