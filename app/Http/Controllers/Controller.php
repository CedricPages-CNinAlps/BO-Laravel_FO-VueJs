<?php

namespace App\Http\Controllers;

use App\Support\Visibility;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests;
    use DispatchesJobs;
    use ValidatesRequests;

    /**
     * D2 : bouton « publier / dépublier » du BO (était recopié dans 12 contrôleurs).
     * La redirection reste propre à chaque module.
     */
    protected function toggleVisibility(Request $request, string $model, $id): void
    {
        $request->validate(['visibility' => Visibility::RULE]);

        $item = $model::findOrFail($id);
        $item->visibility = $request->input('visibility');
        $item->save();
    }
}
