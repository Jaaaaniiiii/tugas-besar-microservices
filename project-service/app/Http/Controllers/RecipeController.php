<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RecipeController extends Controller
{
    /**
     * Get all recipes with menus.
     */
    public function index()
    {
        $recipes = Recipe::with(['menu', 'ingredients', 'steps'])->get();
        return response()->json($recipes);
    }

    /**
     * Get single recipe by menu ID.
     */
    public function showByMenu($menu_id)
    {
        $recipe = Recipe::with(['menu', 'ingredients', 'steps' => function ($query) {
            $query->orderBy('step_number', 'asc');
        }])->where('menu_id', $menu_id)->first();

        if (!$recipe) {
            return response()->json(['error' => 'Recipe not found for this menu'], 404);
        }

        return response()->json($recipe);
    }

    /**
     * Store or Update recipe, ingredients, and steps.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'menu_id' => 'required|exists:menus,id',
            'prep_time_minutes' => 'required|integer|min:0',
            'servings' => 'required|integer|min:1',
            'intensity' => 'required|string|in:High,Medium,Low',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.name' => 'required|string|max:255',
            'ingredients.*.quantity' => 'required|string|max:100',
            'steps' => 'required|array|min:1',
            'steps.*.step_number' => 'required|integer|min:1',
            'steps.*.instruction' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $result = DB::transaction(function () use ($request) {
                $recipe = Recipe::updateOrCreate(
                    ['menu_id' => $request->menu_id],
                    [
                        'prep_time_minutes' => $request->prep_time_minutes,
                        'servings' => $request->servings,
                        'intensity' => $request->intensity,
                    ]
                );

                $recipe->ingredients()->delete();
                foreach ($request->ingredients as $ing) {
                    $recipe->ingredients()->create([
                        'name' => $ing['name'],
                        'quantity' => $ing['quantity'],
                    ]);
                }

                $recipe->steps()->delete();
                foreach ($request->steps as $step) {
                    $recipe->steps()->create([
                        'step_number' => $step['step_number'],
                        'instruction' => $step['instruction'],
                    ]);
                }

                return $recipe->load(['ingredients', 'steps']);
            });

            return response()->json([
                'message' => 'Recipe successfully saved',
                'recipe' => $result
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to save recipe: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Delete recipe.
     */
    public function destroy($id)
    {
        $recipe = Recipe::find($id);

        if (!$recipe) {
            return response()->json(['error' => 'Recipe not found'], 404);
        }

        $recipe->delete();

        return response()->json(['message' => 'Recipe successfully deleted']);
    }
}
