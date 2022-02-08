<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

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

        return view('contents.user.manageUsers', compact('users'));
    }

    // Méthode pour appeler la page d'édition
    public function edit($id)
    {
        $editUser = User::find($id);
        $userRoles = ['reader','editor','admin'];

        return view('contents.user.editUser', compact('editUser','userRoles'));
    }

    // Méthode montrant la mise à jour
    public function update(Request $request, $id)
    {
        $updateUser = User::find($id);
        $updateUser->name = $request->input('name');
        $updateUser->email = $request->input('email');
        $updateUser->role = $request->input('role');
        $updateUser->save();

        return redirect()->route('users-manage');
    }
}
