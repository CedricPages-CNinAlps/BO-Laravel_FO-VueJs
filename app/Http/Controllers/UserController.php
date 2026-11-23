<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;


class UserController extends Controller
{
    /**
     * C4 : même règle que l'affichage de manageUsers. Un super admin gère tous les comptes sauf les super admins,
     * un admin gère tous les comptes sauf les super admins et les admins.
     */
    private function authorizeManage(User $target): void
    {
        $actor = Auth::user()->role;
        $protected = $actor === config('groupemo.roles.super')
            ? [config('groupemo.roles.super')]
            : [config('groupemo.roles.super'), config('groupemo.roles.admin')];

        abort_if(in_array($target->role, $protected, true), 403);
    }

    private function authorizeSelf($id): void
    {
        abort_unless((int) $id === (int) Auth::id(), 403);
    }

    public function destroy($id)
    {
        $deleteUser = User::findOrFail($id);
        $this->authorizeManage($deleteUser);
        $deleteUser->delete();

        return redirect()->route('users-manage');
    }

    private function assignableRoles(): array
    {
        $roles = config('groupemo.roles');

        // Un admin ne peut pas nommer d'autres admins : il ne pourrait plus les gérer ensuite.
        return Auth::user()->role === $roles['super']
            ? [$roles['reader'], $roles['editor'], $roles['admin'], $roles['commerce'], $roles['rh']]
            : [$roles['reader'], $roles['editor'], $roles['commerce'], $roles['rh']];
    }

    public function manageUsers()
    {
        $users = User::all();
        $userRoles = $this->assignableRoles();

        return view('contents.user.manageUsers', compact('users','userRoles'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editUser = User::findOrFail($id);
        $this->authorizeManage($editUser);
        $userRoles = $this->assignableRoles();

        return view('contents.user.editUser', compact('editUser','userRoles'));
    }

    // Méthode pour appeler la page d'édition
    public function editPersonnal($id)
    {
        $this->authorizeSelf($id);
        $editMyInfoUser = User::findOrFail($id);
        return view('contents.user.editMyInformationUser', compact('editMyInfoUser'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateUser = User::findOrFail($id);
        $this->authorizeManage($updateUser);
        $updateUser->name = $request->get('name');
        $updateUser->email = $request->get('email');
        $updateUser->save();

        return redirect()->route('users-manage');
    }

    public function updatePersonnal(Request $request, $id)
    {
        $this->authorizeSelf($id);
        $updateMyInfoUser = User::findOrFail($id);
        $updateMyInfoUser->name = $request->get('name');
        $updateMyInfoUser->email = $request->get('email');
        $updateMyInfoUser->save();

        // users-manage est réservé aux admins : on revient sur la fiche.
        return redirect()->route('edit-my-information', $id);
    }

    public function manageUpdate(Request $request, $id)
    {
        $updateUser = User::findOrFail($id);
        $this->authorizeManage($updateUser);
        // Seuls les rôles proposés par la liste de manageUsers sont acceptés (jamais superAdmin).
        $request->validate(['role' => ['required', Rule::in($this->assignableRoles())]]);
        $updateUser->role = $request->get('role');
        $updateUser->save();

        return redirect()->route('users-manage');
    }

    public function create()
    {
        return view('contents.user.registerUser');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        return redirect()->route('users-manage');
    }
}
