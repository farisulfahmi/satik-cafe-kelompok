@extends('layouts.app')

@section('title', 'Edit Kategori Menu — Satik Cafe')

@section('content')
    <div class="max-w-xl space-y-6">
        <div>
            <h1 class="font-heading text-2xl font-bold text-stone-900 dark:text-stone-100">Edit Kategori Menu</h1>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="bg-white dark:bg-stone-900 rounded-2xl p-6 border border-red-200/80 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-bold mb-1">Nama Kategori</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm"/>
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-bold mb-1">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 text-xs font-semibold">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="rounded"/>
                <span>Kategori aktif</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="satik-accent-btn px-5 py-2.5 rounded-xl text-xs font-bold cursor-pointer">Perbarui</button>
                <a href="{{ route('categories.index') }}" class="px-4 py-2.5 rounded-xl border border-stone-300 text-xs font-semibold">Batal</a>
            </div>
        </form>
    </div>
@endsection