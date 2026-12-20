<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');

        $categories = MenuCategory::orderBy('name')->get();

        $menus = Menu::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(!empty($categoryId), function ($query) use ($categoryId) {
                $query->where('menu_category_id', $categoryId);
            })
            ->orderByDesc('is_best_seller')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('menus.index', compact('menus', 'categories', 'search', 'categoryId'));
    }

    public function create()
    {
        $categories = MenuCategory::where('is_active', true)->orderBy('name')->get();

        return view('menus.create', compact('categories'));
    }

    public function store(StoreMenuRequest $request)
    {
        $validated = $request->validated();
        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('menus', 'public');
        }

        Menu::create([
            'menu_category_id' => $validated['menu_category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'harga' => $validated['harga'],
            'foto' => $fotoPath,
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_available' => $request->has('is_available') ? $request->boolean('is_available') : true,
        ]);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu baru berhasil ditambahkan ke katalog Satik Cafe.');
    }

    public function edit(Menu $menu)
    {
        $categories = MenuCategory::orderBy('name')->get();

        return view('menus.edit', compact('menu', 'categories'));
    }

    public function update(UpdateMenuRequest $request, Menu $menu)
    {
        $validated = $request->validated();
        $fotoPath = $menu->foto;

        if ($request->hasFile('foto')) {
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('menus', 'public');
        }

        $menu->update([
            'menu_category_id' => $validated['menu_category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'harga' => $validated['harga'],
            'foto' => $fotoPath,
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Data menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
            Storage::disk('public')->delete($menu->foto);
        }

        $menu->delete();

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}