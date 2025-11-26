<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Recipe::query();

        if ($request->filled('q')) {
            $query->search($request->q);
        }
        if ($request->filled('meal_type')) {
            $query->byMealType($request->meal_type);
        }
        if ($request->filled('ingredient')) {
            $query->byIngredient($request->ingredient);
        }
        if ($request->has('public_only')) {
            $query->public();
        }

        $recipes = $query->orderBy('title')->get();

        $mealTypes = ['desayuno','almuerzo','cena','snack','postre'];
        $difficulties = ['fácil','media','difícil'];

        return view('recipes.index', compact('recipes','mealTypes','difficulties'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
            'meal_type' => 'nullable|string|max:50',
            'cuisine_type' => 'nullable|string|max:50',
            'difficulty' => 'nullable|string|max:20',
            'prep_time_minutes' => 'nullable|integer|min:0',
            'cook_time_minutes' => 'nullable|integer|min:0',
            'servings' => 'nullable|integer|min:1',
            'tags' => 'nullable|string',
            'is_public' => 'nullable|boolean',
        ]);

        $validated['is_public'] = $request->has('is_public');
        $validated['servings'] = $validated['servings'] ?? 1;

        Recipe::create($validated);

        return redirect()->route('recipes.index')->with('success','Receta creada exitosamente');
    }

    public function update(Request $request, Recipe $recipe): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'sometimes|required|string',
            'instructions' => 'sometimes|required|string',
            'meal_type' => 'nullable|string|max:50',
            'cuisine_type' => 'nullable|string|max:50',
            'difficulty' => 'nullable|string|max:20',
            'prep_time_minutes' => 'nullable|integer|min:0',
            'cook_time_minutes' => 'nullable|integer|min:0',
            'servings' => 'nullable|integer|min:1',
            'tags' => 'nullable|string',
            'is_public' => 'nullable|boolean',
        ]);

        $validated['is_public'] = $request->has('is_public');

        $recipe->update($validated);

        return redirect()->route('recipes.index')->with('success','Receta actualizada');
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        $recipe->delete();
        return redirect()->route('recipes.index')->with('success','Receta eliminada');
    }

    public function togglePublic(Recipe $recipe): RedirectResponse
    {
        $recipe->is_public = !$recipe->is_public;
        $recipe->save();
        return redirect()->route('recipes.index')->with('success','Visibilidad actualizada');
    }
}
