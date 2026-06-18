<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GatewayController extends Controller
{
    private function getHeaders(Request $request)
    {
        $token = $request->cookie('jwt_token');
        return [
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ];
    }

    /**
     * Landing Page
     */
    public function index(Request $request)
    {
        $menus = [];
        try {
            $response = Http::get('http://project-service:8000/api/menus');
            if ($response->successful()) {
                $menus = $response->json();
            }
        } catch (\Exception $e) {
            // Log or ignore for fallback
        }

        // Filter recommendations (first 3 active items)
        $recommendations = array_slice($menus, 0, 3);

        return view('index', compact('recommendations'));
    }

    /**
     * Catalog Page
     */
    public function catalog(Request $request)
    {
        $menus = [];
        $categories = [];
        try {
            $menusResponse = Http::get('http://project-service:8000/api/menus');
            $categoriesResponse = Http::get('http://project-service:8000/api/categories');

            if ($menusResponse->successful()) {
                $menus = $menusResponse->json();
            }
            if ($categoriesResponse->successful()) {
                $categories = $categoriesResponse->json();
            }
        } catch (\Exception $e) {
            // Handle error
        }

        return view('catalog', compact('menus', 'categories'));
    }

    /**
     * Detail Page
     */
    public function detail(Request $request, $id)
    {
        $menu = null;
        $recipe = null;
        try {
            $response = Http::get("http://project-service:8000/api/menus/{$id}");
            if ($response->successful()) {
                $menu = $response->json();
            } else {
                abort(404, 'Menu not found');
            }

            // Check if user is logged in to fetch secret recipes
            $token = $request->cookie('jwt_token');
            if ($token) {
                $verifyResponse = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $token
                ])->post('http://auth-service:8000/api/auth/verify');

                if ($verifyResponse->successful() && $verifyResponse->json('valid')) {
                    $user = $verifyResponse->json('user');
                    if (in_array($user['role'], ['admin', 'chef_staff'])) {
                        // Fetch recipe from Project Service
                        $recipeResponse = Http::withHeaders($this->getHeaders($request))
                            ->get("http://project-service:8000/api/recipes/menu/{$id}");
                        if ($recipeResponse->successful()) {
                            $recipe = $recipeResponse->json();
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // Handle errors
        }

        return view('detail', compact('menu', 'recipe'));
    }

    /**
     * Login Form
     */
    public function loginForm()
    {
        return view('login');
    }

    /**
     * Process Login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        try {
            $response = Http::post('http://auth-service:8000/api/auth/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);

            if ($response->failed()) {
                $errorMsg = $response->json('error') ?: 'Invalid email or password';
                return redirect()->back()->withInput()->withErrors(['message' => $errorMsg]);
            }

            $data = $response->json();
            $token = $data['access_token'];
            $role = $data['user']['role'];

            // Save JWT in HttpOnly cookie
            $cookie = cookie('jwt_token', $token, 120, null, null, false, true); // secure = false for local development

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard')->withCookie($cookie);
            } elseif ($role === 'chef_staff') {
                return redirect()->route('chef.recipes')->withCookie($cookie);
            }

            return redirect()->route('index')->withCookie($cookie);

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['message' => 'Gagal terhubung ke Auth Service: ' . $e->getMessage()]);
        }
    }

    /**
     * Process Logout
     */
    public function logout(Request $request)
    {
        try {
            Http::withHeaders($this->getHeaders($request))
                ->post('http://auth-service:8000/api/auth/logout');
        } catch (\Exception $e) {
            // Ignore
        }

        return redirect()->route('index')->withCookie(cookie()->forget('jwt_token'));
    }

    /**
     * Admin Dashboard
     */
    public function adminDashboard(Request $request)
    {
        $menus = [];
        $categories = [];
        try {
            $menusResponse = Http::get('http://project-service:8000/api/menus');
            $categoriesResponse = Http::get('http://project-service:8000/api/categories');

            if ($menusResponse->successful()) {
                $menus = $menusResponse->json();
            }
            if ($categoriesResponse->successful()) {
                $categories = $categoriesResponse->json();
            }
        } catch (\Exception $e) {
            // Handle error
        }

        return view('admin_dashboard', compact('menus', 'categories'));
    }

    /**
     * Admin: Create Menu
     */
    public function adminCreateMenu(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|integer|min:0',
            'photo_url' => 'nullable|string',
            'discount_percentage' => 'nullable|integer|between:0,100',
            'discount_start_time' => 'nullable',
            'discount_end_time' => 'nullable',
        ]);

        try {
            $response = Http::withHeaders($this->getHeaders($request))
                ->post('http://project-service:8000/api/menus', $request->all());

            if ($response->successful()) {
                return redirect()->route('admin.dashboard')->with('success', 'Menu berhasil ditambahkan.');
            }

            return redirect()->back()->withInput()->withErrors(['message' => 'Gagal membuat menu: ' . $response->body()]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['message' => 'Gagal terhubung ke Project Service: ' . $e->getMessage()]);
        }
    }

    /**
     * Admin: Update Menu
     */
    public function adminUpdateMenu(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|integer|min:0',
            'photo_url' => 'nullable|string',
            'discount_percentage' => 'nullable|integer|between:0,100',
            'discount_start_time' => 'nullable',
            'discount_end_time' => 'nullable',
        ]);

        // Explicitly format parameters for PUT request
        $params = $request->all();
        $params['is_active'] = $request->has('is_active') ? (bool)$request->is_active : true;

        try {
            $response = Http::withHeaders($this->getHeaders($request))
                ->put("http://project-service:8000/api/menus/{$id}", $params);

            if ($response->successful()) {
                return redirect()->route('admin.dashboard')->with('success', 'Menu berhasil diperbarui.');
            }

            return redirect()->back()->withInput()->withErrors(['message' => 'Gagal memperbarui menu: ' . $response->body()]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['message' => 'Gagal terhubung ke Project Service: ' . $e->getMessage()]);
        }
    }

    /**
     * Admin: Delete Menu
     */
    public function adminDeleteMenu(Request $request, $id)
    {
        try {
            $response = Http::withHeaders($this->getHeaders($request))
                ->delete("http://project-service:8000/api/menus/{$id}");

            if ($response->successful()) {
                return redirect()->route('admin.dashboard')->with('success', 'Menu berhasil dihapus.');
            }

            return redirect()->route('admin.dashboard')->withErrors(['message' => 'Gagal menghapus menu: ' . $response->body()]);
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->withErrors(['message' => 'Gagal terhubung ke Project Service: ' . $e->getMessage()]);
        }
    }

    /**
     * Chef: Recipe Management
     */
    public function chefRecipes(Request $request)
    {
        $recipes = [];
        $menus = [];
        try {
            $recipesResponse = Http::withHeaders($this->getHeaders($request))
                ->get('http://project-service:8000/api/recipes');
            $menusResponse = Http::get('http://project-service:8000/api/menus');

            if ($recipesResponse->successful()) {
                $recipes = $recipesResponse->json();
            }
            if ($menusResponse->successful()) {
                $menus = $menusResponse->json();
            }
        } catch (\Exception $e) {
            // Handle error
        }

        return view('chef_recipes', compact('recipes', 'menus'));
    }

    /**
     * Chef: Save/Update Recipe
     */
    public function chefSaveRecipe(Request $request)
    {
        $request->validate([
            'menu_id' => 'required',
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

        try {
            $response = Http::withHeaders($this->getHeaders($request))
                ->post('http://project-service:8000/api/recipes', $request->all());

            if ($response->successful()) {
                return redirect()->route('chef.recipes')->with('success', 'Resep berhasil disimpan.');
            }

            return redirect()->back()->withInput()->withErrors(['message' => 'Gagal menyimpan resep: ' . $response->body()]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['message' => 'Gagal terhubung ke Project Service: ' . $e->getMessage()]);
        }
    }

    /**
     * Chef: Delete Recipe
     */
    public function chefDeleteRecipe(Request $request, $id)
    {
        try {
            $response = Http::withHeaders($this->getHeaders($request))
                ->delete("http://project-service:8000/api/recipes/{$id}");

            if ($response->successful()) {
                return redirect()->route('chef.recipes')->with('success', 'Resep berhasil dihapus.');
            }

            return redirect()->route('chef.recipes')->withErrors(['message' => 'Gagal menghapus resep: ' . $response->body()]);
        } catch (\Exception $e) {
            return redirect()->route('chef.recipes')->withErrors(['message' => 'Gagal terhubung ke Project Service: ' . $e->getMessage()]);
        }
    }
}
