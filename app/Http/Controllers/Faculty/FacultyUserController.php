<?php

namespace App\Http\Controllers\Faculty;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\FacultyUserStoreRequest;
use App\Http\Requests\Faculty\FacultyUserUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class FacultyUserController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->department_id, 403);

        $q = User::query()
            ->with('department')
            ->where('department_id', $request->user()->department_id)
            ->orderByDesc('created_at');

        if ($search = $request->string('q')->toString()) {
            $q->where(function ($qq) use ($search) {
                $qq->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        $users = $q->paginate(15)->withQueryString();

        return view('pages.faculty.users.index', compact('users'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->department_id, 403);

        return view('pages.faculty.users.form', [
            'user' => new User([
                'department_id' => $request->user()->department_id,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(FacultyUserStoreRequest $request): RedirectResponse
    {
        $facultyId = $request->user()->department_id;
        abort_unless($facultyId, 403);

        $newUser = User::query()->create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
            'department_id' => $facultyId,
            'is_active' => $request->boolean('is_active', true),
        ]);
        $newUser->syncRoles([Role::FacultyStaff->value]);

        return redirect()->route('faculty.team.users.index')->with('success', __('สร้างผู้ใช้ในคณะแล้ว'));
    }

    public function edit(Request $request, User $user): View
    {
        abort_unless($request->user()->department_id && (int) $user->department_id === (int) $request->user()->department_id, 403);
        abort_unless($user->hasRole(Role::FacultyStaff), 403);

        return view('pages.faculty.users.form', [
            'user' => $user,
            'mode' => 'edit',
        ]);
    }

    public function update(FacultyUserUpdateRequest $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->department_id && (int) $user->department_id === (int) $request->user()->department_id, 403);
        abort_unless($user->hasRole(Role::FacultyStaff), 403);

        $data = $request->validated();
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('faculty.team.users.index')->with('success', __('อัปเดตผู้ใช้แล้ว'));
    }
}
