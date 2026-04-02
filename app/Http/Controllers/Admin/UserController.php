<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserStoreRequest;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = User::query()->with('faculty')->orderByDesc('created_at');

        if ($search = $request->string('q')->toString()) {
            $q->where(function ($qq) use ($search) {
                $qq->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        $users = $q->paginate(15)->withQueryString();

        return view('pages.admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('pages.admin.users.form', [
            'user' => new User,
            'faculties' => Faculty::query()->orderBy('name_th')->get(),
            'roles' => Role::cases(),
            'mode' => 'create',
        ]);
    }

    public function store(UserStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);
        if (in_array($data['role'], [Role::MuSuperAdmin->value, Role::MuExecutive->value], true)) {
            $data['faculty_id'] = null;
        }

        User::query()->create($data);

        return redirect()->route('admin.users.index')->with('success', __('สร้างผู้ใช้แล้ว'));
    }

    public function edit(User $user): View
    {
        return view('pages.admin.users.form', [
            'user' => $user,
            'faculties' => Faculty::query()->orderBy('name_th')->get(),
            'roles' => Role::cases(),
            'mode' => 'edit',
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
        if (in_array($data['role'], [Role::MuSuperAdmin->value, Role::MuExecutive->value], true)) {
            $data['faculty_id'] = null;
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', __('อัปเดตผู้ใช้แล้ว'));
    }
}
