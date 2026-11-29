<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Utilisateurs') }}</h2>
    </x-slot>

    @php
        $roles = config('groupemo.roles');
        $noms = [$roles['super'] => 'Super administrateur', $roles['admin'] => 'Administrateur', $roles['editor'] => 'Éditeur',
                 $roles['commerce'] => 'Commercial', $roles['reader'] => 'Lecture seule', $roles['rh'] => 'Ressources humaines'];
        $moi = Auth::user();
        // même règle que UserController::authorizeManage : un super admin gère tout sauf les super admins, un admin gère tout sauf les admins
        $gerable = fn ($u) => $u->id !== $moi->id && ($moi->role === $roles['super'] ? $u->role !== $roles['super'] : ! in_array($u->role, [$roles['super'], $roles['admin']], true));
    @endphp

    <div class="text-start">
        <form action="{{ route('user-add') }}" method="post" class="bo-carte mb-3">
            @csrf
            <h3>Inviter un utilisateur</h3>
            <p class="form-text mt-0">La personne reçoit un email avec un lien pour choisir elle-même son mot de passe.</p>
            <div class="row g-2 align-items-end">
                <div class="col-md-3"><label class="form-label" for="name">Nom</label>
                    <input class="form-control" id="name" name="name" required maxlength="255" value="{{ old('name') }}"></div>
                <div class="col-md-4"><label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" name="email" type="email" required maxlength="255" value="{{ old('email') }}"></div>
                <div class="col-md-3"><label class="form-label" for="role">Rôle</label>
                    <select class="form-select" id="role" name="role" required>
                        @foreach ($userRoles as $role)
                            <option value="{{ $role }}" @selected(old('role', $roles['editor']) === $role)>{{ $noms[$role] ?? $role }}</option>
                        @endforeach
                    </select></div>
                <div class="col-md-2"><button class="btn btn-success w-100" type="submit">Inviter</button></div>
            </div>
        </form>

        <table class="table bo-tableau align-middle">
            <thead><tr><th>Nom</th><th>Rôle</th><th>État</th><th>Double auth.</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @foreach ($users as $user)
                <tr @class(['text-secondary' => $user->actif === false])>
                    <td><strong>{{ $user->name }}</strong>@if ($user->id === $moi->id) <span class="badge text-bg-light">vous</span>@endif<br><span class="small">{{ $user->email }}</span></td>
                    <td>
                        @if ($gerable($user))
                            <form action="/bo-groupe-mo/user/manage-update/{{ $user->id }}" method="post" class="d-flex gap-1">
                                @method('PUT') @csrf
                                <select class="form-select form-select-sm" name="role" aria-label="Rôle de {{ $user->name }}" onchange="this.form.submit()">
                                    @foreach ($userRoles as $role)
                                        <option value="{{ $role }}" @selected($user->role === $role)>{{ $noms[$role] ?? $role }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            {{ $noms[$user->role] ?? $user->role }}
                        @endif
                    </td>
                    <td>@if ($user->actif === false)<span class="badge text-bg-secondary">Désactivé</span>@else<span class="badge text-bg-success">Actif</span>@endif</td>
                    <td>@if ($user->totp_active_le)<span class="badge text-bg-success">Activée</span>@elseif ($user->doitAvoirDeuxFacteurs() && config('groupemo.deux_facteurs_obligatoire'))<span class="badge text-bg-warning">À activer</span>@else — @endif</td>
                    <td class="text-end">
                        <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                            @if ($gerable($user))
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('edit-user', $user->id) }}">Modifier</a>
                                <form action="{{ route('user-lien', $user->id) }}" method="post">@csrf
                                    <button class="btn btn-sm btn-outline-secondary" type="submit" title="Envoie un email pour choisir un nouveau mot de passe">Lien mot de passe</button></form>
                                <form action="{{ route('user-actif', $user->id) }}" method="post">@csrf
                                    <button class="btn btn-sm btn-outline-secondary" type="submit">{{ $user->actif === false ? 'Réactiver' : 'Désactiver' }}</button></form>
                                @if ($moi->role === $roles['super'] && $user->totp_active_le)
                                    <form action="{{ route('user-deux-facteurs', $user->id) }}" method="post" onsubmit="return confirm(@js('Réinitialiser la double authentification de ' . $user->name . ' ? À utiliser si son téléphone est perdu.'))">@csrf
                                        <button class="btn btn-sm btn-outline-warning" type="submit">Réinit. double auth.</button></form>
                                @endif
                                <form action="/bo-groupe-mo/user/delete/{{ $user->id }}" method="post" onsubmit="return confirm(@js('Supprimer définitivement le compte de ' . $user->name . ' ? « Désactiver » garde son historique.'))">
                                    @method('DELETE') @csrf
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
