<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    /**
     * Get all active menus.
     */
    public function index()
    {
        $menus = Menu::with('category')->where('is_active', true)->get();
        return response()->json($menus);
    }

    /**
     * Get all categories.
     */
    public function categories()
    {
        return response()->json(Category::all());
    }

    /**
     * Get single menu.
     */
    public function show($id)
    {
        $menu = Menu::with(['category', 'recipe.ingredients', 'recipe.steps'])->find($id);

        if (!$menu) {
            return response()->json(['error' => 'Menu not found'], 404);
        }

        return response()->json($menu);
    }

    /**
     * Store new menu (Admin only).
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|integer|min:0',
            'photo_url' => 'nullable|string',
            'discount_percentage' => 'nullable|integer|between:0,100',
            'discount_start_time' => 'nullable|date_format:H:i:s',
            'discount_end_time' => 'nullable|date_format:H:i:s',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $menu = Menu::create($request->all());

        return response()->json([
            'message' => 'Menu successfully created',
            'menu' => $menu
        ], 201);
    }

    /**
     * Update menu (Admin only).
     */
    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json(['error' => 'Menu not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'sometimes|integer|min:0',
            'photo_url' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
            'discount_percentage' => 'nullable|integer|between:0,100',
            'discount_start_time' => 'nullable|date_format:H:i:s',
            'discount_end_time' => 'nullable|date_format:H:i:s',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $menu->update($request->all());

        return response()->json([
            'message' => 'Menu successfully updated',
            'menu' => $menu
        ]);
    }

    /**
     * Delete menu (Admin only).
     */
    public function destroy($id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json(['error' => 'Menu not found'], 404);
        }

        $menu->delete();

        return response()->json(['message' => 'Menu successfully deleted']);
    }
}
