<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Http\Request;

class PublicMenuController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = $request->query('category');

        $bestSellers = Menu::query()
            ->with('category')
            ->where('is_available', true)
            ->where('is_best_seller', true)
            ->orderBy('name')
            ->get();

        $categories = MenuCategory::query()
            ->where('is_active', true)
            ->with(['menus' => function ($q) use ($search) {
                $q->where('is_available', true)
                    ->when($search !== '', function ($sub) use ($search) {
                        $sub->where(function ($inner) use ($search) {
                            $inner->where('name', 'like', "%{$search}%")
                                ->orWhere('description', 'like', "%{$search}%");
                        });
                    })
                    ->orderByDesc('is_best_seller')
                    ->orderBy('name');
            }])
            ->when(!empty($selectedCategory), function ($query) use ($selectedCategory) {
                $query->where('slug', $selectedCategory);
            })
            ->orderBy('name')
            ->get();

        return view('home', compact('bestSellers', 'categories', 'search', 'selectedCategory'));
    }
}