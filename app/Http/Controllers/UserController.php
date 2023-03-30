<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;


class UserController extends Controller
{
    public function destroy($id)
    {
        $deleteUser = User::find($id);
        $deleteUser->delete();

        return redirect()->route('users-manage');
    }

    public function manageUsers()
    {
        $users = User::all();
        $userRoles = [env('USER_READER'),env('USER_EDITOR'),env('USER_ADMIN'),env('USER_COMMERCE'),env('USER_RH')];

        return view('contents.user.manageUsers', compact('users','userRoles'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editUser = User::find($id);
        $userRoles = [env('USER_READER'),env('USER_EDITOR'),env('USER_ADMIN'),env('USER_COMMERCE'),env('USER_RH')];

        return view('contents.user.editUser', compact('editUser','userRoles'));
    }

    // Méthode pour appeler la page d'édition
    public function editPersonnal($id)
    {
        $editMyInfoUser = User::find($id);
        return view('contents.user.editMyInformationUser', compact('editMyInfoUser'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateUser = User::find($id);
        $updateUser->name = $request->get('name');
        $updateUser->email = $request->get('email');
        $updateUser->save();

        return redirect()->route('users-manage');
    }

    public function updatePersonnal(Request $request, $id)
    {
        $updateMyInfoUser = User::find($id);
        $updateMyInfoUser->name = $request->get('name');
        $updateMyInfoUser->email = $request->get('email');
        $updateMyInfoUser->save();

        return redirect()->route('users-manage');
    }

    public function manageUpdate(Request $request, $id)
    {
        $updateUser = User::find($id);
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
