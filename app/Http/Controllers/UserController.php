<?php

namespace App\Http\Controllers;

use App\Models\User;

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

        return view('contents.user.manageUsers', ['users' => $users]);
    }
}
