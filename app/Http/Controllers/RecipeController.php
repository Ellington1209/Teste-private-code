<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use App\Models\Recipe;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RecipeController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        
        // busca as receitas com a media de avaliacoes
        $recipes = Recipe::withAvg('ratings', 'score')
            ->withCount('ratings')
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('recipes.index', compact('recipes'));
    }

    public function create(): View
    {
        return view('recipes.create');
    }

    public function store(StoreRecipeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $recipe = Recipe::create($data + ['user_id' => Auth::id()]);

        return redirect()->route('recipes.show', $recipe)->with('success', 'Receita criada com sucesso!');
    }

    public function show(Recipe $recipe): View
    {
        $recipe->loadAvg('ratings', 'score')
            ->loadCount('ratings')
            ->load(['user', 'comments' => fn($q) => $q->latest()->with('user')]);

        return view('recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe): View
    {
        $this->authorize('update', $recipe);
        return view('recipes.edit', compact('recipe'));
    }

    public function update(UpdateRecipeRequest $request, Recipe $recipe): RedirectResponse
    {
        $this->authorize('update', $recipe);

        $recipe->update($request->validated());

        return redirect()->route('recipes.show', $recipe)->with('success', 'Receita atualizada com sucesso!');
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        $this->authorize('delete', $recipe);
        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Receita excluída com sucesso!');
    }
}
