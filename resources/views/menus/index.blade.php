@extends('layouts.app')

@section('title', 'Daftar Menu — Satik Cafe')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="font-heading text-2xl font-bold text-stone-900 dark:text-stone-100">Master Menu</h1>
                <p class="text-xs text-stone-500 dark:text-stone-400">Kelola harga, status ketersediaan, dan flag Best Seller menu Satik Cafe.</p>
            </div>
            <a href="{{ route('menus.create') }}" class="satik-accent-btn px-4 py-2.5 rounded-xl text-xs font-bold">
                + Tambah Menu
            </a>
        </div>

        <form method="GET" action="{{ route('menus.index') }}" class="bg-white dark:bg-stone-900 rounded-2xl p-4 border border-red-200/80 flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Cari nama menu..."
                class="flex-1 px-3.5 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm"
            />
            <select name="category_id" class="px-3.5 py-2 rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) ($categoryId ?? '') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-red-900 text-white text-xs font-bold cursor-pointer">
                Filter
            </button>
        </form>

        <div class="bg-white dark:bg-stone-900 rounded-2xl border border-red-200/80 overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-red-100 dark:border-stone-800 text-[11px] uppercase text-stone-500">
                        <th class="py-3 px-4">Menu</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Harga</th>
                        <th class="py-3 px-4">Best Seller</th>
                        <th class="py-3 px-4">Ketersediaan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-red-100/70 dark:divide-stone-800">
                    @forelse($menus as $menu)
                        <tr>
                            <td class="py-3 px-4 font-bold">{{ $menu->name }}</td>
                            <td class="py-3 px-4">{{ $menu->category->name ?? '-' }}</td>
                            <td class="py-3 px-4 font-mono font-bold">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                @if($menu->is_best_seller)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900">Best Seller</span>
                                @else
                                    <span class="text-xs text-stone-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $menu->is_available ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('menus.edit', $menu) }}" class="text-xs font-bold text-red-800 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('menus.destroy', $menu) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-red-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-stone-500">Belum ada data menu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $menus->links() }}</div>
    </div>
@endsection