<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRatingRequest;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(StoreRatingRequest $request, Recipe $recipe): RedirectResponse
    {
        $recipe->ratings()->updateOrCreate(
            ['user_id' => Auth::id()],
            ['score' => $request->score]
        );

        return redirect()->route('recipes.show', $recipe)->with('success', 'Avaliação salva com sucesso!');
    }
}
