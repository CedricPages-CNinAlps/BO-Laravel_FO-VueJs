<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;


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
        $updateUser->fill($this->validerFiche($request, $updateUser))->save();

        return redirect()->route('users-manage');
    }

    public function updatePersonnal(Request $request, $id)
    {
        $this->authorizeSelf($id);
        $updateMyInfoUser = User::findOrFail($id);
        $updateMyInfoUser->fill($this->validerFiche($request, $updateMyInfoUser))->save();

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

    /** S5 : nom et email obligatoires, email valide et unique (un doublon provoquait une erreur 500). */
    private function validerFiche(Request $request, User $user): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);
    }

    /**
     * Refonte-BO (B7) : invitation. L'admin choisit le nom, l'email et le rôle ; la personne reçoit un lien pour choisir
     * elle-même son mot de passe (l'admin ne le connaît jamais).
     */
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email:rfc|max:255|unique:users',
            'role' => ['required', Rule::in($this->assignableRoles())],
        ]);
        $user = new User();
        $user->forceFill($donnees + ['password' => Hash::make(Str::random(64))])->save();
        Password::sendResetLink(['email' => $user->email]);

        return redirect()->route('users-manage')->with('success', 'Compte créé : ' . $user->email . ' a reçu un lien pour choisir son mot de passe.');
    }

    public function envoyerLien($id)
    {
        $user = User::findOrFail($id);
        $this->authorizeManage($user);
        Password::sendResetLink(['email' => $user->email]);

        return back()->with('success', 'Lien de réinitialisation envoyé à ' . $user->email . '.');
    }

    /** Désactiver garde le compte et son historique, mais bloque la connexion (et coupe la session en cours). */
    public function basculerActif($id)
    {
        $user = User::findOrFail($id);
        $this->authorizeManage($user);
        abort_if($user->id === Auth::id(), 403);
        $user->forceFill(['actif' => ! ($user->actif ?? true)])->save();

        return back()->with('success', $user->name . ($user->actif ? ' peut de nouveau se connecter.' : ' ne peut plus se connecter.'));
    }

    /** Téléphone perdu : la personne réactivera la double authentification à sa prochaine connexion. Super admin seulement. */
    public function reinitialiserDeuxFacteurs($id)
    {
        abort_unless(Auth::user()->role === config('groupemo.roles.super'), 403);
        $user = User::findOrFail($id);
        $user->forceFill(['totp_secret' => null, 'totp_active_le' => null])->save();

        return back()->with('success', 'Double authentification de ' . $user->name . ' réinitialisée.');
    }
}
