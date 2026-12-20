@extends('layouts.app')

@section('title', 'Edit Menu — Satik Cafe')

@section('content')
    <div class="max-w-2xl space-y-6">
        <div>
            <h1 class="font-heading text-2xl font-bold text-stone-900 dark:text-stone-100">Edit Menu</h1>
        </div>

        <form method="POST" action="{{ route('menus.update', $menu) }}" enctype="multipart/form-data" class="bg-white dark:bg-stone-900 rounded-2xl p-6 border border-red-200/80 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="menu_category_id" class="block text-xs font-bold mb-1">Kategori Menu</label>
                <select id="menu_category_id" name="menu_category_id" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) old('menu_category_id', $menu->menu_category_id) === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('menu_category_id')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-xs font-bold mb-1">Nama Menu</label>
                <input id="name" type="text" name="name" value="{{ old('name', $menu->name) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm"/>
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="harga" class="block text-xs font-bold mb-1">Harga (Rp)</label>
                <input id="harga" type="number" name="harga" value="{{ old('harga', $menu->harga) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm"/>
                @error('harga')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-bold mb-1">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm">{{ old('description', $menu->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="foto" class="block text-xs font-bold mb-1">Ganti Foto Menu</label>
                <input id="foto" type="file" name="foto" accept="image/*" class="w-full text-xs"/>
                @error('foto')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-6 pt-1">
                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $menu->is_best_seller) ? 'checked' : '' }} class="rounded"/>
                    <span>Tandai sebagai Best Seller</span>
                </label>

                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', $menu->is_available) ? 'checked' : '' }} class="rounded"/>
                    <span>Tersedia (tampil di Menu QR)</span>
                </label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="satik-accent-btn px-5 py-2.5 rounded-xl text-xs font-bold cursor-pointer">Perbarui Menu</button>
                <a href="{{ route('menus.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-300 text-xs font-semibold">Batal</a>
            </div>
        </form>
    </div>
@endsection