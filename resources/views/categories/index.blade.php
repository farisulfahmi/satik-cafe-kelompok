@extends('layouts.app')

@section('title', 'Kategori Menu — Satik Cafe')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="font-heading text-2xl font-bold text-stone-900 dark:text-stone-100">Kategori Menu</h1>
                <p class="text-xs text-stone-500 dark:text-stone-400">Kelola kategori menu Satik Cafe.</p>
            </div>
            <a href="{{ route('categories.create') }}" class="satik-accent-btn px-4 py-2.5 rounded-xl text-xs font-bold">
                + Tambah Kategori
            </a>
        </div>

        <form method="GET" action="{{ route('categories.index') }}" class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-red-200/80 flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Cari kategori..."
                class="flex-1 px-3.5 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm"
            />
            <button type="submit" class="px-4 py-2 rounded-xl bg-red-900 text-white text-xs font-bold cursor-pointer">
                Cari
            </button>
        </form>

        <div class="bg-white dark:bg-stone-900 rounded-2xl border border-red-200/80 overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-red-100 dark:border-stone-800 text-[11px] uppercase text-stone-500">
                        <th class="py-3 px-4">Nama Kategori</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4">Jumlah Menu</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-red-100/70 dark:divide-stone-800">
                    @forelse($categories as $category)
                        <tr>
                            <td class="py-3 px-4 font-bold">{{ $category->name }}</td>
                            <td class="py-3 px-4 text-stone-500">{{ $category->description ?? '-' }}</td>
                            <td class="py-3 px-4 font-mono">{{ $category->menus_count }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('categories.edit', $category) }}" class="text-xs font-bold text-red-800 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-red-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-stone-500">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $categories->links() }}</div>
    </div>
@endsection