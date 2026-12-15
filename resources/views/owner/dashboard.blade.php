@extends('layouts.app')

@section('title', 'Dashboard Owner — Satik Cafe')

@section('content')
    @php
        $summaryCards = [
            [
                'label' => 'Omzet Hari Ini',
                'value' => 'Rp ' . number_format($todayRevenue ?? 1850000, 0, ',', '.'),
                'sub' => '+14% dibanding rata-rata sif kemarin',
                'icon' => 'payments',
                'badge' => 'Hari Ini',
            ],
            [
                'label' => 'Pesanan Aktif',
                'value' => $activeOrdersCount ?? 9,
                'sub' => '6 pesanan meja QR • 3 antrean kasir',
                'icon' => 'coffee_maker',
                'badge' => 'Live',
            ],
            [
                'label' => 'Stok Bahan Menipis',
                'value' => ($lowStockCount ?? 3) . ' Item',
                'sub' => 'Susu UHT, Biji House Blend & Cup 12oz',
                'icon' => 'inventory_2',
                'badge' => 'Perlu Cek',
            ],
            [
                'label' => 'Staf Bertugas',
                'value' => ($activeStaffCount ?? 4) . ' Orang',
                'sub' => '1 Head Barista • 3 Barista aktif di sif',
                'icon' => 'group',
                'badge' => 'Sif Aktif',
            ],
        ];

        $recentOrders = $recentOrders ?? [
            ['code' => '#INV-261215-018', 'table' => 'Meja 04', 'items' => '2x Kopi Susu Gula Aren, 1x Croissant', 'total' => 76000, 'status' => 'Sedang Dir racik', 'time' => '07.28'],
            ['code' => '#INV-261215-017', 'table' => 'Meja 01', 'items' => '1x Americano Ice, 1x Caramel Latte', 'total' => 58000, 'status' => 'Selesai', 'time' => '07.19'],
            ['code' => '#INV-261215-016', 'table' => 'Takeaway', 'items' => '3x Matcha Latte, 2x Kentang Goreng', 'total' => 129000, 'status' => 'Selesai', 'time' => '07.05'],
            ['code' => '#INV-261215-015', 'table' => 'Meja 07', 'items' => '2x Manual Brew V60', 'total' => 64000, 'status' => 'Menunggu Bayar', 'time' => '06.54'],
        ];

        $lowStockItems = $lowStockItems ?? [
            ['name' => 'Susu UHT Full Cream', 'remaining' => '2,4 L', 'minimum' => '5,0 L', 'pct' => 48],
            ['name' => 'Biji Kopi House Blend', 'remaining' => '1,1 kg', 'minimum' => '2,5 kg', 'pct' => 44],
            ['name' => 'Cup Plastik 12oz + Lid', 'remaining' => '65 pcs', 'minimum' => '150 pcs', 'pct' => 43],
        ];

        $weeklySales = $weeklySales ?? [
            ['day' => 'Sen', 'pct' => 62, 'amount' => '1,42 jt'],
            ['day' => 'Sel', 'pct' => 78, 'amount' => '1,85 jt'],
            ['day' => 'Rab', 'pct' => 55, 'amount' => '1,28 jt'],
            ['day' => 'Kam', 'pct' => 70, 'amount' => '1,64 jt'],
            ['day' => 'Jum', 'pct' => 88, 'amount' => '2,10 jt'],
            ['day' => 'Sab', 'pct' => 100, 'amount' => '2,65 jt'],
            ['day' => 'Min', 'pct' => 92, 'amount' => '2,31 jt'],
        ];
    @endphp

    <div class="space-y-6">
        <!-- Banner Header Dashboard -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-red-950 via-red-900 to-red-800 text-white p-6 sm:p-7 shadow-lg border border-red-900/60">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-red-100 text-[11px] font-bold uppercase tracking-wider">
                        <span class="material-symbols-outlined text-[15px]">storefront</span>
                        Satik Cafe • Ringkasan Pemilik
                    </span>
                    <h1 class="font-heading text-2xl sm:text-3xl font-extrabold mt-2.5 tracking-tight">
                        Dashboard Owner
                    </h1>
                    <p class="text-xs sm:text-sm text-red-100/90 mt-1 max-w-2xl">
                        Pantau performa penjualan harian, antrean pesanan QR meja &amp; kasir, kondisi stok bahan baku, serta akses cepat ke modul operasional.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    @if(\Illuminate\Support\Facades\Route::has('pos.index'))
                        <a href="{{ route('pos.index') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white text-red-900 hover:bg-red-50 text-xs font-bold shadow transition-colors">
                            <span class="material-symbols-outlined text-[18px]">point_of_sale</span>
                            <span>Buka Terminal POS</span>
                        </a>
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('reports.financial'))
                        <a href="{{ route('reports.financial') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-950/70 hover:bg-red-950 text-white border border-red-400/30 text-xs font-bold transition-colors">
                            <span class="material-symbols-outlined text-[18px]">bar_chart</span>
                            <span>Laporan Keuangan</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- 4 Kartu Metrik Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach($summaryCards as $card)
                <div class="bg-white dark:bg-stone-900 rounded-2xl p-5 border border-red-200/70 dark:border-stone-800 shadow-sm hover:border-red-400/70 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-stone-500 dark:text-stone-400">{{ $card['label'] }}</p>
                            <p class="font-heading text-xl sm:text-2xl font-extrabold text-stone-900 dark:text-stone-100 mt-1.5">
                                {{ $card['value'] }}
                            </p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-red-50 dark:bg-red-950/60 text-red-800 dark:text-red-300 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">{{ $card['icon'] }}</span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-red-100/80 dark:border-stone-800 flex items-center justify-between gap-2 text-[11px]">
                        <span class="text-stone-500 dark:text-stone-400 truncate">{{ $card['sub'] }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-red-100/80 dark:bg-red-950/80 text-red-800 dark:text-red-300 font-bold shrink-0">
                            {{ $card['badge'] }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Grafik Penjualan Mingguan & Peringatan Stok -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Grafik Batang Sederhana 7 Hari -->
            <div class="lg:col-span-2 bg-white dark:bg-stone-900 rounded-2xl p-6 border border-red-200/70 dark:border-stone-800 shadow-sm flex flex-col justify-between">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-red-700 dark:text-red-400">Tren Pendapatan</span>
                        <h2 class="font-heading text-base sm:text-lg font-bold text-stone-900 dark:text-stone-100">
                            Ringkasan Penjualan 7 Hari Terakhir
                        </h2>
                    </div>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-red-50 dark:bg-red-950/60 text-red-800 dark:text-red-300">
                        Satik Cafe POS
                    </span>
                </div>

                <div class="grid grid-cols-7 gap-2 sm:gap-4 items-end h-48 pt-4 border-b border-red-100 dark:border-stone-800 pb-3">
                    @foreach($weeklySales as $bar)
                        <div class="flex flex-col items-center h-full justify-end gap-2">
                            <span class="text-[10px] font-mono font-semibold text-stone-500 dark:text-stone-400">
                                {{ $bar['amount'] }}
                            </span>
                            <div class="w-full max-w-[38px] bg-red-100/70 dark:bg-stone-800 rounded-t-xl h-32 flex items-end overflow-hidden">
                                <div style="height: {{ $bar['pct'] }}%"
                                     class="w-full rounded-t-xl bg-gradient-to-t from-red-900 to-red-700 transition-all duration-300"></div>
                            </div>
                            <span class="text-xs font-bold text-stone-700 dark:text-stone-300">{{ $bar['day'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex items-center justify-between text-xs text-stone-500 dark:text-stone-400">
                    <span>Data contoh siap dihubungkan ke tabel transaksi.</span>
                    <span class="font-semibold text-red-800 dark:text-red-300">Puncak: Sabtu</span>
                </div>
            </div>

            <!-- Stok Bahan Baku Perlu Perhatian -->
            <div class="bg-white dark:bg-stone-900 rounded-2xl p-6 border border-red-200/70 dark:border-stone-800 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-red-700 dark:text-red-400">Inventori</span>
                            <h2 class="font-heading text-base sm:text-lg font-bold text-stone-900 dark:text-stone-100">
                                Stok Menipis
                            </h2>
                        </div>
                        @if(\Illuminate\Support\Facades\Route::has('inventory.index'))
                            <a href="{{ route('inventory.index') }}" class="text-xs font-bold text-red-800 dark:text-red-300 hover:underline">
                                Kelola
                            </a>
                        @endif
                    </div>

                    <div class="space-y-4">
                        @foreach($lowStockItems as $stock)
                            <div class="p-3.5 rounded-xl bg-red-50/50 dark:bg-stone-800/60 border border-red-100 dark:border-stone-800 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-bold text-stone-900 dark:text-stone-100">{{ $stock['name'] }}</span>
                                    <span class="font-mono font-bold text-red-800 dark:text-red-300">
                                        {{ $stock['remaining'] }} / {{ $stock['minimum'] }}
                                    </span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-red-100 dark:bg-stone-700 overflow-hidden">
                                    <div style="width: {{ $stock['pct'] }}%" class="h-full rounded-full bg-red-700"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-4">
                    Segera lakukan restok agar racikan menu di POS &amp; antrean barista tidak terhambat.
                </p>
            </div>
        </div>

        <!-- Tabel Transaksi / Pesanan Terbaru -->
        <div class="bg-white dark:bg-stone-900 rounded-2xl p-6 border border-red-200/70 dark:border-stone-800 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-red-700 dark:text-red-400">Aktivitas Kasir &amp; QR</span>
                    <h2 class="font-heading text-base sm:text-lg font-bold text-stone-900 dark:text-stone-100">
                        Pesanan Terbaru
                    </h2>
                </div>
                <span class="text-xs text-stone-500 dark:text-stone-400">Pembaruan sif berjalan</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-red-100 dark:border-stone-800 text-[11px] uppercase tracking-wider text-stone-500 dark:text-stone-400">
                            <th class="py-3 pr-4 font-bold">Kode</th>
                            <th class="py-3 px-4 font-bold">Meja / Tipe</th>
                            <th class="py-3 px-4 font-bold">Rincian Menu</th>
                            <th class="py-3 px-4 font-bold">Total</th>
                            <th class="py-3 px-4 font-bold">Status</th>
                            <th class="py-3 pl-4 font-bold text-right">Jam</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-red-100/70 dark:divide-stone-800">
                        @foreach($recentOrders as $order)
                            <tr class="hover:bg-red-50/40 dark:hover:bg-stone-800/40 transition-colors">
                                <td class="py-3.5 pr-4 font-mono font-bold text-red-900 dark:text-red-300 whitespace-nowrap">
                                    {{ $order['code'] }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-stone-800 dark:text-stone-200 whitespace-nowrap">
                                    {{ $order['table'] }}
                                </td>
                                <td class="py-3.5 px-4 text-stone-600 dark:text-stone-400">
                                    {{ $order['items'] }}
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-stone-900 dark:text-stone-100 whitespace-nowrap">
                                    Rp {{ number_format($order['total'], 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold bg-red-100/80 dark:bg-red-950/80 text-red-800 dark:text-red-300">
                                        {{ $order['status'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-right font-mono text-xs text-stone-500 dark:text-stone-400 whitespace-nowrap">
                                    {{ $order['time'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection