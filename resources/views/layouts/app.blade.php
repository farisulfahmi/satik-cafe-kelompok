<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'Satik Cafe — Kedai Kopi & Ruang Kreatif')</title>

    <script>
        (function () {
            try {
                const root = document.documentElement;
                const savedTheme = localStorage.getItem('color-theme') || 'light';
                const savedFont = localStorage.getItem('satik-font-family') || 'Poppins';
                const savedFontSize = localStorage.getItem('satik-font-size') || 'normal';
                const savedCardTheme = localStorage.getItem('satik-card-theme') || 'default';
                const savedAccent = localStorage.getItem('satik-accent-color') || 'crimson';
                const savedRadius = localStorage.getItem('satik-card-radius') || '2xl';
                const savedScrollTrack = localStorage.getItem('satik-scroll-track') || 'show';

                root.classList.toggle('dark', savedTheme === 'dark');
                root.dataset.fontFamily = savedFont;
                root.dataset.fontSize = savedFontSize;
                root.dataset.cardTheme = savedCardTheme;
                root.dataset.accentColor = savedAccent;
                root.dataset.cardRadius = savedRadius;
                root.dataset.scrollTrack = savedScrollTrack;
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        script: ['"Dancing Script"', 'cursive'],
                        heading: ['"Montserrat"', 'sans-serif'],
                        body: ['"Poppins"', 'sans-serif'],
                        sans: ['"Poppins"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --satik-font: 'Poppins', sans-serif;
            --satik-base-size: 16px;
            --satik-card-bg: #ffffff;
            --satik-card-border: #fecaca;
            --satik-card-radius: 1rem;
            --satik-accent: #991b1b;
            --satik-accent-mid: #b91c1c;
            --satik-accent-dark: #450a0a;
            --satik-accent-soft: #fef2f2;
        }

        /* Jenis & Ukuran Font */
        html[data-font-family="Poppins"] { --satik-font: 'Poppins', sans-serif; }
        html[data-font-family="Montserrat"] { --satik-font: 'Montserrat', sans-serif; }
        html[data-font-family="Dancing Script"] { --satik-font: 'Dancing Script', cursive; }

        html[data-font-size="small"] { --satik-base-size: 14px; }
        html[data-font-size="normal"] { --satik-base-size: 16px; }
        html[data-font-size="large"] { --satik-base-size: 18px; }

        /* Sudut Card */
        html[data-card-radius="lg"] { --satik-card-radius: 0.75rem; }
        html[data-card-radius="xl"] { --satik-card-radius: 1rem; }
        html[data-card-radius="2xl"] { --satik-card-radius: 1.25rem; }
        html[data-card-radius="sharp"] { --satik-card-radius: 0.25rem; }

        /* Warna Aksen */
        html[data-accent-color="crimson"] {
            --satik-accent: #991b1b;
            --satik-accent-mid: #b91c1c;
            --satik-accent-dark: #450a0a;
            --satik-accent-soft: #fef2f2;
        }
        html[data-accent-color="espresso"] {
            --satik-accent: #78350f;
            --satik-accent-mid: #92400e;
            --satik-accent-dark: #291507;
            --satik-accent-soft: #fffbeb;
        }
        html[data-accent-color="terracotta"] {
            --satik-accent: #c2410c;
            --satik-accent-mid: #ea580c;
            --satik-accent-dark: #431407;
            --satik-accent-soft: #fff7ed;
        }
        html[data-accent-color="plum"] {
            --satik-accent: #881337;
            --satik-accent-mid: #be123c;
            --satik-accent-dark: #3b0718;
            --satik-accent-soft: #fff1f2;
        }

        /* Warna Card (Mode Terang) */
        html[data-card-theme="default"] { --satik-card-bg: #ffffff; --satik-card-border: #fecaca; }
        html[data-card-theme="rose-tint"] { --satik-card-bg: #ffe4e6; --satik-card-border: #fda4af; }
        html[data-card-theme="cream"] { --satik-card-bg: #fef3c7; --satik-card-border: #fcd34d; }
        html[data-card-theme="slate-card"] { --satik-card-bg: #f5f5f4; --satik-card-border: #d6d3d1; }

        /* Warna Card (Mode Gelap) */
        html.dark[data-card-theme="default"] { --satik-card-bg: #1c1917; --satik-card-border: #292524; }
        html.dark[data-card-theme="rose-tint"] { --satik-card-bg: #311018; --satik-card-border: #6b1d2f; }
        html.dark[data-card-theme="cream"] { --satik-card-bg: #2c2110; --satik-card-border: #5c4319; }
        html.dark[data-card-theme="slate-card"] { --satik-card-bg: #18181b; --satik-card-border: #3f3f46; }

        html {
            font-size: var(--satik-base-size);
        }

        html, body, body * {
            font-family: var(--satik-font);
        }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined' !important;
            font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 22;
        }
        .font-script {
            font-family: 'Dancing Script', cursive !important;
        }

        body {
            overflow-x: hidden;
        }

        /* Terapkan Warna Aksen ke Topbar, Footer, Tombol Aktif & Banner */
        header.satik-topbar,
        footer.satik-footer {
            background-color: var(--satik-accent-dark) !important;
            border-color: var(--satik-accent) !important;
        }

        .satik-accent-btn,
        aside#sidebar a.active-nav,
        header.satik-topbar button.active-nav {
            background-color: var(--satik-accent-mid) !important;
            color: #ffffff !important;
        }

        main .bg-gradient-to-r.from-red-950 {
            background-image: linear-gradient(to right, var(--satik-accent-dark), var(--satik-accent), var(--satik-accent-mid)) !important;
        }

        /* Terapkan Warna & Sudut Card */
        main .rounded-2xl.border,
        aside#sidebar {
            background-color: var(--satik-card-bg) !important;
            border-color: var(--satik-card-border) !important;
        }

        main .rounded-2xl {
            border-radius: var(--satik-card-radius) !important;
        }

        .active-nav .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 550, 'GRAD' 0, 'opsz' 22;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .page-liquid-track {
            position: fixed;
            top: 86px;
            right: 6px;
            bottom: 14px;
            width: 7px;
            border-radius: 9999px;
            background: rgba(153, 27, 27, 0.14);
            border: 1px solid rgba(153, 27, 27, 0.25);
            overflow: hidden;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s ease;
            z-index: 40;
        }
        .page-liquid-track.is-visible {
            opacity: 1;
        }
        html[data-scroll-track="hide"] .page-liquid-track {
            display: none !important;
        }
        .liquid-scroll-fill {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 0%;
            border-radius: 9999px;
            background: linear-gradient(to top, var(--satik-accent-dark), var(--satik-accent) 70%, #ef4444);
            transition: height 0.05s linear;
        }

        .pref-btn-active {
            border-color: var(--satik-accent-mid) !important;
            background-color: var(--satik-accent-soft) !important;
            color: var(--satik-accent-dark) !important;
            font-weight: 700 !important;
        }
        html.dark .pref-btn-active {
            background-color: var(--satik-accent-dark) !important;
            color: #ffffff !important;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-red-50/40 dark:bg-stone-950 text-stone-900 dark:text-stone-100 antialiased transition-colors duration-200 min-h-screen flex flex-col">

    @php
        $user = auth()->user();
        $role = $user->role ?? 'owner';
        $userName = $user->name ?? 'Pengguna';
        $userEmail = $user->email ?? '';
        $initial = strtoupper(substr($userName, 0, 1));
        $formattedRole = ucwords(str_replace('_', ' ', $role));

        $safeRoute = function (string $name, array $params = [], string $fallback = '#') {
            return \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : $fallback;
        };

        $isAnyRoute = function (array $patterns) {
            foreach ($patterns as $pattern) {
                if (request()->routeIs($pattern)) {
                    return true;
                }
            }
            return false;
        };

        // TOPBAR: Menu utama kafe beserta dropdown rincian ke bawah
        $topbarGroups = [];

        if ($role === 'owner') {
            $topbarGroups[] = [
                'key' => 'beranda',
                'label' => 'Beranda',
                'icon' => 'dashboard',
                'active' => $isAnyRoute(['dashboard']),
                'direct_url' => $safeRoute('dashboard', [], url('/dashboard')),
                'items' => [
                    ['label' => 'Dashboard Owner', 'desc' => 'Ringkasan omzet, pesanan & performa kafe', 'icon' => 'insights', 'url' => $safeRoute('dashboard', [], url('/dashboard')), 'active' => $isAnyRoute(['dashboard'])],
                    ['label' => 'Halaman Publik / QR Meja', 'desc' => 'Pratinjau katalog menu & pemesanan tamu', 'icon' => 'qr_code_2', 'url' => $safeRoute('public.landing', [], url('/')), 'active' => $isAnyRoute(['public.landing'])],
                ],
            ];
        }

        $topbarGroups[] = [
            'key' => 'operasional',
            'label' => 'Operasional',
            'icon' => 'point_of_sale',
            'active' => $isAnyRoute(['pos.*', 'shifts.*', 'barista.*', 'tables.*']),
            'direct_url' => null,
            'items' => [
                ['label' => 'Terminal Kasir (POS)', 'desc' => 'Input pesanan dine-in, takeaway, keranjang & bayar', 'icon' => 'point_of_sale', 'url' => $safeRoute('pos.index'), 'active' => $isAnyRoute(['pos.*'])],
                ['label' => 'Antrean Barista (KDS)', 'desc' => 'Status racikan kopi, minuman & sajian dapur', 'icon' => 'coffee_maker', 'url' => $safeRoute('barista.queue'), 'active' => $isAnyRoute(['barista.*'])],
                ['label' => 'Sif Kasir & Cash Drawer', 'desc' => 'Buka/tutup laci kas & rekap modal awal', 'icon' => 'payments', 'url' => $safeRoute('shifts.index'), 'active' => $isAnyRoute(['shifts.*'])],
                ['label' => 'Manajemen Meja & QR', 'desc' => 'Nomor meja, status okupansi & cetak QR', 'icon' => 'table_restaurant', 'url' => $safeRoute('tables.index'), 'active' => $isAnyRoute(['tables.*'])],
            ],
        ];

        if (in_array($role, ['owner', 'head_barista'])) {
            $topbarGroups[] = [
                'key' => 'produk_stok',
                'label' => 'Produk & Stok',
                'icon' => 'inventory_2',
                'active' => $isAnyRoute(['products.*', 'categories.*', 'inventory.*', 'recipes.*']),
                'direct_url' => null,
                'items' => [
                    ['label' => 'Kelola Menu & Produk', 'desc' => 'Katalog kopi, non-kopi, pastry & harga jual', 'icon' => 'restaurant_menu', 'url' => $safeRoute('products.index'), 'active' => $isAnyRoute(['products.*'])],
                    ['label' => 'Kategori Menu', 'desc' => 'Pengelompokan jenis menu & ketersediaan', 'icon' => 'category', 'url' => $safeRoute('categories.index'), 'active' => $isAnyRoute(['categories.*'])],
                    ['label' => 'Stok Bahan Baku (Inventori)', 'desc' => 'Biji kopi, susu, sirup, cup & stok aman', 'icon' => 'inventory_2', 'url' => $safeRoute('inventory.index'), 'active' => $isAnyRoute(['inventory.*'])],
                    ['label' => 'Resep & Takaran (BOM)', 'desc' => 'Komposisi gramasi/ml bahan per sajian', 'icon' => 'menu_book', 'url' => $safeRoute('recipes.index'), 'active' => $isAnyRoute(['recipes.*'])],
                ],
            ];
        }

        if ($role === 'owner') {
            $topbarGroups[] = [
                'key' => 'keuangan',
                'label' => 'Keuangan',
                'icon' => 'account_balance_wallet',
                'active' => $isAnyRoute(['reports.*', 'expenses.*']),
                'direct_url' => null,
                'items' => [
                    ['label' => 'Laporan Keuangan', 'desc' => 'Rekap penjualan, metode bayar & transaksi', 'icon' => 'bar_chart', 'url' => $safeRoute('reports.financial'), 'active' => $isAnyRoute(['reports.financial'])],
                    ['label' => 'Laporan Laba Rugi', 'desc' => 'Pendapatan bersih, HPP bahan & margin kafe', 'icon' => 'trending_up', 'url' => $safeRoute('reports.profit-loss', [], $safeRoute('reports.financial')), 'active' => $isAnyRoute(['reports.profit-loss'])],
                    ['label' => 'Pengeluaran & Belanja Bahan', 'desc' => 'Catat belanja roastery, susu, listrik & gas', 'icon' => 'receipt_long', 'url' => $safeRoute('expenses.index', [], $safeRoute('reports.financial')), 'active' => $isAnyRoute(['expenses.*'])],
                    ['label' => 'Arus Kas & Rekonsiliasi Sif', 'desc' => 'Cashflow harian & selisih kas antar sif', 'icon' => 'account_balance', 'url' => $safeRoute('reports.cashflow', [], $safeRoute('reports.financial')), 'active' => $isAnyRoute(['reports.cashflow'])],
                ],
            ];

            $topbarGroups[] = [
                'key' => 'staf',
                'label' => 'Staf',
                'icon' => 'group',
                'active' => $isAnyRoute(['staff.*', 'owner.attendances', 'owner.work-shifts.*', 'owner.schedules.*']),
                'direct_url' => null,
                'items' => [
                    ['label' => 'Tambah & Kelola Staf', 'desc' => 'Akun owner, head barista & barista', 'icon' => 'person_add', 'url' => $safeRoute('staff.index'), 'active' => $isAnyRoute(['staff.*'])],
                    ['label' => 'Atur Jadwal Sif Staf', 'desc' => 'Penempatan sif pagi, siang & malam', 'icon' => 'calendar_month', 'url' => $safeRoute('owner.schedules.index'), 'active' => $isAnyRoute(['owner.schedules.*'])],
                    ['label' => 'Pengaturan Jam Sif', 'desc' => 'Durasi & jam mulai-selesai tiap sif kerja', 'icon' => 'schedule', 'url' => $safeRoute('owner.work-shifts.index'), 'active' => $isAnyRoute(['owner.work-shifts.*'])],
                    ['label' => 'Rekap Absensi Staf', 'desc' => 'Kehadiran, keterlambatan & log masuk', 'icon' => 'badge', 'url' => $safeRoute('owner.attendances'), 'active' => $isAnyRoute(['owner.attendances'])],
                ],
            ];
        }

        $topbarGroups[] = [
            'key' => 'komunikasi',
            'label' => 'Komunikasi',
            'icon' => 'forum',
            'active' => $isAnyRoute(['chat.*', 'announcements.*']),
            'direct_url' => null,
            'items' => [
                ['label' => 'Chat Tim & Staf', 'desc' => 'Koordinasi kasir, barista & manajemen', 'icon' => 'forum', 'url' => $safeRoute('chat.index'), 'active' => $isAnyRoute(['chat.*'])],
                ['label' => 'Catatan Operasional & Pengumuman', 'desc' => 'Info stok habis, promo & briefing sif', 'icon' => 'campaign', 'url' => $safeRoute('announcements.index', [], $safeRoute('chat.index')), 'active' => $isAnyRoute(['announcements.*'])],
            ],
        ];

        $topbarLabels = [];
        foreach ($topbarGroups as $group) {
            $topbarLabels[] = mb_strtolower(trim($group['label']));
            foreach ($group['items'] ?? [] as $sub) {
                $topbarLabels[] = mb_strtolower(trim($sub['label']));
            }
        }
        $topbarLabels = array_flip($topbarLabels);

        // SIDEBAR: Menu khusus kafe yang BERBEDA dari topbar (tanpa dropdown & tanpa logo)
        $rawSidebarSections = [];

        if ($role === 'owner') {
            $rawSidebarSections[] = [
                'title' => 'LAYANAN & TRANSAKSI',
                'links' => [
                    ['label' => 'Riwayat Struk & Void', 'icon' => 'receipt', 'url' => $safeRoute('pos.receipts', [], $safeRoute('pos.index', [], url('/dashboard'))), 'active' => request()->routeIs('pos.receipts')],
                    ['label' => 'Denah & Reservasi Meja', 'icon' => 'grid_view', 'url' => $safeRoute('tables.floorplan', [], $safeRoute('tables.index', [], url('/dashboard'))), 'active' => request()->routeIs('tables.floorplan')],
                    ['label' => 'Promo, Diskon & Bundling', 'icon' => 'sell', 'url' => $safeRoute('promos.index', [], $safeRoute('products.index', [], url('/dashboard'))), 'active' => request()->routeIs('promos.*')],
                    ['label' => 'Varian & Modifier Menu', 'icon' => 'tune', 'url' => $safeRoute('modifiers.index', [], $safeRoute('products.index', [], url('/dashboard'))), 'active' => request()->routeIs('modifiers.*')],
                ],
            ];

            $rawSidebarSections[] = [
                'title' => 'SUPPLIER & KUALITAS',
                'links' => [
                    ['label' => 'Daftar Supplier & Roastery', 'icon' => 'local_shipping', 'url' => $safeRoute('suppliers.index', [], $safeRoute('inventory.index', [], url('/dashboard'))), 'active' => request()->routeIs('suppliers.*')],
                    ['label' => 'Stok Opname & Waste Log', 'icon' => 'fact_check', 'url' => $safeRoute('inventory.opname', [], $safeRoute('inventory.index', [], url('/dashboard'))), 'active' => request()->routeIs('inventory.opname')],
                    ['label' => 'Kalibrasi Grinder & Mesin Kopi', 'icon' => 'coffee', 'url' => $safeRoute('equipment.calibration', [], $safeRoute('recipes.index', [], url('/dashboard'))), 'active' => request()->routeIs('equipment.*')],
                ],
            ];

            $rawSidebarSections[] = [
                'title' => 'PENGATURAN KEDAI',
                'links' => [
                    ['label' => 'Profil & Identitas Satik Cafe', 'icon' => 'storefront', 'url' => $safeRoute('settings.cafe', [], url('/dashboard')), 'active' => request()->routeIs('settings.cafe')],
                    ['label' => 'Format Struk & Printer Kasir', 'icon' => 'print', 'url' => $safeRoute('settings.printer', [], $safeRoute('pos.index', [], url('/dashboard'))), 'active' => request()->routeIs('settings.printer')],
                    ['label' => 'Metode Pembayaran & Pajak', 'icon' => 'credit_card', 'url' => $safeRoute('settings.payments', [], $safeRoute('reports.financial', [], url('/dashboard'))), 'active' => request()->routeIs('settings.payments')],
                    ['label' => 'Log Aktivitas Sistem', 'icon' => 'history', 'url' => $safeRoute('logs.activity', [], url('/dashboard')), 'active' => request()->routeIs('logs.*')],
                ],
            ];
        } elseif ($role === 'head_barista') {
            $rawSidebarSections[] = [
                'title' => 'KUALITAS & BAR',
                'links' => [
                    ['label' => 'Kalibrasi Grinder & Mesin Kopi', 'icon' => 'coffee', 'url' => $safeRoute('equipment.calibration', [], $safeRoute('recipes.index', [], url('/dashboard'))), 'active' => request()->routeIs('equipment.*')],
                    ['label' => 'Varian & Modifier Menu', 'icon' => 'tune', 'url' => $safeRoute('modifiers.index', [], $safeRoute('products.index', [], url('/dashboard'))), 'active' => request()->routeIs('modifiers.*')],
                ],
            ];

            $rawSidebarSections[] = [
                'title' => 'STOK & BELANJA BAHAN',
                'links' => [
                    ['label' => 'Stok Opname & Waste Log', 'icon' => 'fact_check', 'url' => $safeRoute('inventory.opname', [], $safeRoute('inventory.index', [], url('/dashboard'))), 'active' => request()->routeIs('inventory.opname')],
                    ['label' => 'Pengajuan Belanja Bahan', 'icon' => 'shopping_cart_checkout', 'url' => $safeRoute('inventory.requests', [], $safeRoute('inventory.index', [], url('/dashboard'))), 'active' => request()->routeIs('inventory.requests')],
                    ['label' => 'Daftar Supplier & Roastery', 'icon' => 'local_shipping', 'url' => $safeRoute('suppliers.index', [], $safeRoute('inventory.index', [], url('/dashboard'))), 'active' => request()->routeIs('suppliers.*')],
                ],
            ];
        } else {
            $rawSidebarSections[] = [
                'title' => 'PINTASAN BARISTA',
                'links' => [
                    ['label' => 'Pesanan Siap Antar', 'icon' => 'takeout_dining', 'url' => $safeRoute('barista.ready', [], $safeRoute('barista.queue', [], url('/dashboard'))), 'active' => request()->routeIs('barista.ready')],
                    ['label' => 'Kalibrasi Grinder & Mesin Kopi', 'icon' => 'coffee', 'url' => $safeRoute('equipment.calibration', [], $safeRoute('barista.queue', [], url('/dashboard'))), 'active' => request()->routeIs('equipment.*')],
                    ['label' => 'Checklist Kebersihan & Tutup Sif', 'icon' => 'task_alt', 'url' => $safeRoute('shifts.checklist', [], $safeRoute('shifts.index', [], url('/dashboard'))), 'active' => request()->routeIs('shifts.checklist')],
                ],
            ];
        }

        $sidebarSections = [];
        foreach ($rawSidebarSections as $sec) {
            $filteredLinks = array_values(array_filter($sec['links'], function ($link) use ($topbarLabels) {
                return !isset($topbarLabels[mb_strtolower(trim($link['label']))]);
            }));

            if (!empty($filteredLinks)) {
                $sidebarSections[] = [
                    'title' => $sec['title'],
                    'links' => $filteredLinks,
                ];
            }
        }
    @endphp

    <!-- Indikator Cairan Scroll Halaman -->
    <div id="page-liquid-track" class="page-liquid-track" aria-hidden="true">
        <div id="page-liquid-fill" class="liquid-scroll-fill"></div>
    </div>

    <!-- TOPBAR -->
    <header class="satik-topbar sticky top-0 z-30 bg-red-950 text-white border-b border-red-900 shadow-md transition-colors duration-200">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 h-[74px] flex items-center justify-between gap-3">

            <!-- Kiri: Tombol Sidebar Mobile + Logo Gambar Satik Cafe + Menu Dropdown Topbar -->
            <div class="flex items-center gap-2.5 lg:gap-4 min-w-0">
                <button id="mobile-sidebar-btn" type="button" aria-label="Buka Sidebar"
                    class="lg:hidden p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors cursor-pointer">
                    <span class="material-symbols-outlined">menu</span>
                </button>

                <a href="{{ $safeRoute('dashboard', [], url('/dashboard')) }}" class="flex items-center shrink-0 pr-1">
                    <img src="{{ asset('images/logo-satik.png') }}"
                         alt="Logo Satik Cafe"
                         class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl object-cover bg-white border border-white/30 shadow-xs"
                         onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"/>
                    <span class="hidden w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-white text-red-950 font-heading font-extrabold text-base items-center justify-center shadow-xs">
                        SC
                    </span>
                </a>

                <!-- Menu Topbar dengan Dropdown ke Bawah -->
                <nav aria-label="Navigasi Topbar" class="hidden xl:flex items-center gap-1">
                    @foreach($topbarGroups as $group)
                        <div class="relative" data-dropdown-root>
                            <button type="button"
                                data-dropdown-trigger
                                aria-expanded="false"
                                class="flex items-center gap-1 px-3 py-2 rounded-xl text-xs font-semibold transition-all cursor-pointer {{ $group['active'] ? 'active-nav shadow-sm ring-1 ring-white/30' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                                <span class="material-symbols-outlined text-[18px]">{{ $group['icon'] }}</span>
                                <span>{{ $group['label'] }}</span>
                                <span class="material-symbols-outlined text-[17px] transition-transform duration-200" data-dropdown-chevron>expand_more</span>
                            </button>

                            <div data-dropdown-panel
                                class="hidden absolute left-0 mt-2 w-72 rounded-2xl bg-white dark:bg-stone-900 text-stone-900 dark:text-stone-100 border border-red-200/80 dark:border-red-900/70 shadow-2xl py-2 z-50">
                                <div class="px-3.5 py-1.5 border-b border-red-100 dark:border-stone-800 flex items-center justify-between">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-red-800 dark:text-red-300">
                                        {{ $group['label'] }}
                                    </span>
                                    @if(!empty($group['direct_url']) && $group['direct_url'] !== '#')
                                        <a href="{{ $group['direct_url'] }}" class="text-[11px] font-bold text-red-700 dark:text-red-400 hover:underline">
                                            Buka
                                        </a>
                                    @endif
                                </div>

                                <div class="p-1.5 space-y-1">
                                    @foreach($group['items'] as $sub)
                                        <a href="{{ $sub['url'] }}"
                                           class="flex items-start gap-3 px-3 py-2.5 rounded-xl transition-colors {{ $sub['active'] ? 'bg-red-100/90 dark:bg-red-950/70 text-red-900 dark:text-red-200 font-semibold' : 'text-stone-700 dark:text-stone-300 hover:bg-red-50 dark:hover:bg-stone-800/70' }}">
                                            <span class="material-symbols-outlined text-[20px] mt-0.5 shrink-0 {{ $sub['active'] ? 'text-red-800 dark:text-red-300' : 'text-red-700/70 dark:text-stone-400' }}">
                                                {{ $sub['icon'] }}
                                            </span>
                                            <div class="min-w-0">
                                                <div class="text-xs font-bold leading-snug">{{ $sub['label'] }}</div>
                                                <div class="text-[11px] text-stone-500 dark:text-stone-400 leading-tight mt-0.5">{{ $sub['desc'] }}</div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </nav>
            </div>

            <!-- Kanan: Jam + 1 Menu Dropdown Profil (Nama User, Pengaturan Tampilan & Logout) -->
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-medium text-white/90">
                    <span class="material-symbols-outlined text-[16px]">schedule</span>
                    <span id="live-clock">--.--.--</span>
                </div>

                <div class="relative" data-dropdown-root>
                    <button type="button"
                        data-dropdown-trigger
                        aria-expanded="false"
                        class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/20 text-xs text-white shadow-xs transition-colors cursor-pointer">
                        <span class="satik-accent-btn w-6 h-6 rounded-full flex items-center justify-center font-bold text-[11px] shrink-0">
                            {{ $initial }}
                        </span>
                        <span class="font-semibold max-w-[125px] truncate">{{ $userName }}</span>
                        <span class="hidden md:inline-block text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-black/30 text-white border border-white/15">
                            {{ $formattedRole }}
                        </span>
                        <span class="material-symbols-outlined text-[17px] transition-transform duration-200" data-dropdown-chevron>expand_more</span>
                    </button>

                    <div data-dropdown-panel
                        class="hidden absolute right-0 mt-2 w-72 rounded-2xl bg-white dark:bg-stone-900 text-stone-900 dark:text-stone-100 border border-red-200/80 dark:border-red-900/70 shadow-2xl py-2 z-50">
                        <div class="px-4 py-2.5 border-b border-red-100 dark:border-stone-800">
                            <div class="text-xs font-bold text-stone-900 dark:text-stone-100 truncate">{{ $userName }}</div>
                            <div class="text-[11px] text-stone-500 dark:text-stone-400 truncate">{{ $userEmail ?: $formattedRole }}</div>
                        </div>

                        <div class="p-1.5 space-y-1">
                            <button type="button" id="open-appearance-modal"
                                class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold text-stone-700 dark:text-stone-200 hover:bg-red-50 dark:hover:bg-stone-800/80 transition-colors cursor-pointer text-left">
                                <span class="material-symbols-outlined text-[19px] text-red-700 dark:text-red-400">palette</span>
                                <div>
                                    <div class="font-bold">Pengaturan Tampilan</div>
                                    <div class="text-[10px] text-stone-500 dark:text-stone-400">Mode gelap/terang, warna card &amp; font</div>
                                </div>
                            </button>

                            <form method="POST" action="{{ $safeRoute('logout', [], url('/logout')) }}" class="pt-1 border-t border-red-100 dark:border-stone-800">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-bold text-red-700 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/50 transition-colors cursor-pointer text-left">
                                    <span class="material-symbols-outlined text-[19px]">logout</span>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Overlay Mobile Sidebar -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-30 hidden lg:hidden"></div>

    <!-- WRAPPER SIDEBAR + KONTEN UTAMA -->
    <div class="flex-1 flex min-h-0 max-w-[1600px] w-full mx-auto">

        <!-- SIDEBAR -->
        <aside id="sidebar"
            class="fixed lg:sticky top-[74px] left-0 z-40 lg:z-10 h-[calc(100vh-74px)] w-64 shrink-0 bg-white dark:bg-stone-900 border-r border-red-200/80 dark:border-stone-800 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0">

            <nav aria-label="Menu Samping" class="flex-1 overflow-y-auto no-scrollbar px-3.5 py-4 space-y-5">
                @foreach($sidebarSections as $section)
                    <div>
                        <p class="px-3 mb-1.5 text-[10px] font-extrabold uppercase tracking-widest text-red-800/80 dark:text-red-300/80">
                            {{ $section['title'] }}
                        </p>
                        <div class="space-y-1">
                            @foreach($section['links'] as $link)
                                <a href="{{ $link['url'] }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ $link['active'] ? 'active-nav shadow-sm' : 'text-stone-700 dark:text-stone-300 hover:bg-red-50 dark:hover:bg-stone-800/80 hover:text-red-900 dark:hover:text-white' }}">
                                    <span class="material-symbols-outlined text-[18px] shrink-0">
                                        {{ $link['icon'] }}
                                    </span>
                                    <span class="truncate">{{ $link['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="px-4 py-3 border-t border-red-100 dark:border-stone-800 bg-red-50/50 dark:bg-stone-950/50 text-[11px] text-stone-500 dark:text-stone-400 flex items-center justify-between">
                <span>Satik Cafe POS</span>
                <span class="font-bold text-red-800 dark:text-red-300">{{ $formattedRole }}</span>
            </div>
        </aside>

        <!-- KONTEN HALAMAN -->
        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8">
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-300 text-sm">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800/60 text-red-700 dark:text-red-300 text-sm">
                    <span class="material-symbols-outlined text-[20px]">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- MODAL PENGATURAN TAMPILAN -->
    <div id="appearance-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white dark:bg-stone-900 text-stone-900 dark:text-stone-100 border border-red-200/80 dark:border-stone-800 shadow-2xl overflow-hidden">
            <div class="satik-topbar px-5 py-4 bg-red-950 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">palette</span>
                    <h2 class="text-sm font-bold">Pengaturan Tampilan Satik Cafe</h2>
                </div>
                <button type="button" id="close-appearance-modal" class="p-1 rounded-lg hover:bg-white/15 cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <div class="p-5 space-y-5 max-h-[80vh] overflow-y-auto text-xs">
                <!-- Mode Gelap / Terang -->
                <div>
                    <label class="block font-bold mb-2">Mode Tema</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" data-theme-option="light" class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold hover:bg-red-50 dark:hover:bg-stone-800 cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">light_mode</span>
                            <span>Terang</span>
                        </button>
                        <button type="button" data-theme-option="dark" class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold hover:bg-red-50 dark:hover:bg-stone-800 cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">dark_mode</span>
                            <span>Gelap</span>
                        </button>
                    </div>
                </div>

                <!-- Warna Card -->
                <div>
                    <label class="block font-bold mb-2">Warna Card</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <button type="button" data-card-theme="default" class="py-2 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold cursor-pointer">Putih</button>
                        <button type="button" data-card-theme="rose-tint" class="py-2 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold cursor-pointer">Merah Muda</button>
                        <button type="button" data-card-theme="cream" class="py-2 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold cursor-pointer">Krem Latte</button>
                        <button type="button" data-card-theme="slate-card" class="py-2 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold cursor-pointer">Abu Halus</button>
                    </div>
                </div>

                <!-- Warna Aksen -->
                <div>
                    <label class="block font-bold mb-2">Warna Aksen (Topbar &amp; Tombol)</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <button type="button" data-accent-option="crimson" class="py-2 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold cursor-pointer">Marun</button>
                        <button type="button" data-accent-option="espresso" class="py-2 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold cursor-pointer">Espresso</button>
                        <button type="button" data-accent-option="terracotta" class="py-2 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold cursor-pointer">Terracotta</button>
                        <button type="button" data-accent-option="plum" class="py-2 px-3 rounded-xl border border-stone-300 dark:border-stone-700 font-semibold cursor-pointer">Berry</button>
                    </div>
                </div>

                <!-- Jenis Font & Ukuran Font -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="select-font-family" class="block font-bold mb-1.5">Jenis Font</label>
                        <select id="select-font-family" class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 font-medium">
                            <option value="Poppins">Poppins</option>
                            <option value="Montserrat">Montserrat</option>
                            <option value="Dancing Script">Dancing Script</option>
                        </select>
                    </div>
                    <div>
                        <label for="select-font-size" class="block font-bold mb-1.5">Ukuran Font</label>
                        <select id="select-font-size" class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 font-medium">
                            <option value="small">Kecil</option>
                            <option value="normal">Normal</option>
                            <option value="large">Besar</option>
                        </select>
                    </div>
                </div>

                <!-- Sudut Card & Indikator Scroll -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="select-card-radius" class="block font-bold mb-1.5">Sudut Card</label>
                        <select id="select-card-radius" class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 font-medium">
                            <option value="2xl">Bulat Luas</option>
                            <option value="xl">Sedang</option>
                            <option value="lg">Ramping</option>
                            <option value="sharp">Tegas</option>
                        </select>
                    </div>
                    <div>
                        <label for="select-scroll-track" class="block font-bold mb-1.5">Indikator Scroll</label>
                        <select id="select-scroll-track" class="w-full rounded-xl border border-stone-300 dark:border-stone-700 bg-white dark:bg-stone-800 px-3 py-2 font-medium">
                            <option value="show">Tampilkan</option>
                            <option value="hide">Sembunyikan</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="px-5 py-3.5 border-t border-red-100 dark:border-stone-800 flex items-center justify-between gap-2">
                <button type="button" id="reset-appearance-btn" class="px-3.5 py-2 rounded-xl border border-stone-300 dark:border-stone-700 text-xs font-semibold hover:bg-stone-100 dark:hover:bg-stone-800 cursor-pointer">
                    Reset Default
                </button>
                <button type="button" id="done-appearance-btn" class="satik-accent-btn px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                    Selesai
                </button>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="satik-footer bg-red-950 text-red-100 border-t border-red-900 py-4 px-6 text-center transition-colors duration-200">
        <p class="text-xs text-red-200">
            © {{ date('Y') }} Satik Supply • Satik Cafe POS. All rights reserved.
        </p>
    </footer>

    <script>
        const htmlElement = document.documentElement;

        function syncModalActiveButtons() {
            const currentTheme = htmlElement.classList.contains('dark') ? 'dark' : 'light';
            const currentCard = htmlElement.getAttribute('data-card-theme') || 'default';
            const currentAccent = htmlElement.getAttribute('data-accent-color') || 'crimson';

            document.querySelectorAll('[data-theme-option]').forEach((btn) => {
                btn.classList.toggle('pref-btn-active', btn.getAttribute('data-theme-option') === currentTheme);
            });
            document.querySelectorAll('[data-card-theme]').forEach((btn) => {
                btn.classList.toggle('pref-btn-active', btn.getAttribute('data-card-theme') === currentCard);
            });
            document.querySelectorAll('[data-accent-option]').forEach((btn) => {
                btn.classList.toggle('pref-btn-active', btn.getAttribute('data-accent-option') === currentAccent);
            });
        }

        function applyTheme(theme) {
            const isDark = theme === 'dark';
            htmlElement.classList.toggle('dark', isDark);
            try {
                localStorage.setItem('color-theme', isDark ? 'dark' : 'light');
            } catch (e) {}
            syncModalActiveButtons();
        }

        function setPreference(attr, storageKey, value) {
            htmlElement.setAttribute(attr, value);
            try {
                localStorage.setItem(storageKey, value);
            } catch (e) {}
            syncModalActiveButtons();
        }

        (function initPreferences() {
            try {
                const savedTheme = localStorage.getItem('color-theme') || 'light';
                const fontFamily = localStorage.getItem('satik-font-family') || 'Poppins';
                const fontSize = localStorage.getItem('satik-font-size') || 'normal';
                const cardTheme = localStorage.getItem('satik-card-theme') || 'default';
                const accent = localStorage.getItem('satik-accent-color') || 'crimson';
                const radius = localStorage.getItem('satik-card-radius') || '2xl';
                const scrollTrack = localStorage.getItem('satik-scroll-track') || 'show';

                htmlElement.classList.toggle('dark', savedTheme === 'dark');
                setPreference('data-font-family', 'satik-font-family', fontFamily);
                setPreference('data-font-size', 'satik-font-size', fontSize);
                setPreference('data-card-theme', 'satik-card-theme', cardTheme);
                setPreference('data-accent-color', 'satik-accent-color', accent);
                setPreference('data-card-radius', 'satik-card-radius', radius);
                setPreference('data-scroll-track', 'satik-scroll-track', scrollTrack);

                const fontSel = document.getElementById('select-font-family');
                const sizeSel = document.getElementById('select-font-size');
                const radSel = document.getElementById('select-card-radius');
                const scrSel = document.getElementById('select-scroll-track');
                if (fontSel) fontSel.value = fontFamily;
                if (sizeSel) sizeSel.value = fontSize;
                if (radSel) radSel.value = radius;
                if (scrSel) scrSel.value = scrollTrack;
                syncModalActiveButtons();
            } catch (e) {}
        })();

        // Modal Pengaturan Tampilan
        (function () {
            const modal = document.getElementById('appearance-modal');
            const openBtn = document.getElementById('open-appearance-modal');
            const closeBtn = document.getElementById('close-appearance-modal');
            const doneBtn = document.getElementById('done-appearance-btn');
            const resetBtn = document.getElementById('reset-appearance-btn');

            function openModal() {
                if (!modal) return;
                syncModalActiveButtons();
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            if (openBtn) openBtn.addEventListener('click', openModal);
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (doneBtn) doneBtn.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeModal();
                });
            }

            document.querySelectorAll('[data-theme-option]').forEach((btn) => {
                btn.addEventListener('click', () => applyTheme(btn.getAttribute('data-theme-option')));
            });

            document.querySelectorAll('[data-card-theme]').forEach((btn) => {
                btn.addEventListener('click', () => setPreference('data-card-theme', 'satik-card-theme', btn.getAttribute('data-card-theme')));
            });

            document.querySelectorAll('[data-accent-option]').forEach((btn) => {
                btn.addEventListener('click', () => setPreference('data-accent-color', 'satik-accent-color', btn.getAttribute('data-accent-option')));
            });

            const fontSel = document.getElementById('select-font-family');
            const sizeSel = document.getElementById('select-font-size');
            const radSel = document.getElementById('select-card-radius');
            const scrSel = document.getElementById('select-scroll-track');

            if (fontSel) fontSel.addEventListener('change', () => setPreference('data-font-family', 'satik-font-family', fontSel.value));
            if (sizeSel) sizeSel.addEventListener('change', () => setPreference('data-font-size', 'satik-font-size', sizeSel.value));
            if (radSel) radSel.addEventListener('change', () => setPreference('data-card-radius', 'satik-card-radius', radSel.value));
            if (scrSel) scrSel.addEventListener('change', () => setPreference('data-scroll-track', 'satik-scroll-track', scrSel.value));

            if (resetBtn) {
                resetBtn.addEventListener('click', () => {
                    applyTheme('light');
                    setPreference('data-font-family', 'satik-font-family', 'Poppins');
                    setPreference('data-font-size', 'satik-font-size', 'normal');
                    setPreference('data-card-theme', 'satik-card-theme', 'default');
                    setPreference('data-accent-color', 'satik-accent-color', 'crimson');
                    setPreference('data-card-radius', 'satik-card-radius', '2xl');
                    setPreference('data-scroll-track', 'satik-scroll-track', 'show');

                    if (fontSel) fontSel.value = 'Poppins';
                    if (sizeSel) sizeSel.value = 'normal';
                    if (radSel) radSel.value = '2xl';
                    if (scrSel) scrSel.value = 'show';
                });
            }
        })();

        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const clockEl = document.getElementById('live-clock');
            if (clockEl) {
                clockEl.textContent = `${hours}.${minutes}.${seconds}`;
            }
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Dropdown Topbar & Profil
        (function () {
            const roots = Array.from(document.querySelectorAll('[data-dropdown-root]'));

            function closeAllDropdowns(exceptRoot = null) {
                roots.forEach((root) => {
                    if (root === exceptRoot) return;
                    const panel = root.querySelector('[data-dropdown-panel]');
                    const trigger = root.querySelector('[data-dropdown-trigger]');
                    const chevron = root.querySelector('[data-dropdown-chevron]');
                    if (panel) panel.classList.add('hidden');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                    if (chevron) chevron.classList.remove('rotate-180');
                });
            }

            roots.forEach((root) => {
                const trigger = root.querySelector('[data-dropdown-trigger]');
                const panel = root.querySelector('[data-dropdown-panel]');
                const chevron = root.querySelector('[data-dropdown-chevron]');
                if (!trigger || !panel) return;

                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const willOpen = panel.classList.contains('hidden');
                    closeAllDropdowns(willOpen ? root : null);
                    panel.classList.toggle('hidden', !willOpen);
                    trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                    if (chevron) chevron.classList.toggle('rotate-180', willOpen);
                });
            });

            document.addEventListener('click', function () {
                closeAllDropdowns();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeAllDropdowns();
                }
            });
        })();

        // Toggle Sidebar di Mobile/Tablet
        (function () {
            const btn = document.getElementById('mobile-sidebar-btn');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            function toggleSidebar() {
                if (!sidebar || !overlay) return;
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }

            if (btn) btn.addEventListener('click', toggleSidebar);
            if (overlay) overlay.addEventListener('click', toggleSidebar);
        })();

        // Indikator Cairan Scroll Halaman
        (function () {
            const pageTrack = document.getElementById('page-liquid-track');
            const pageFill = document.getElementById('page-liquid-fill');
            let ticking = false;

            function renderPageLiquid() {
                const docEl = document.documentElement;
                const pageMax = Math.max(
                    docEl.scrollHeight - window.innerHeight,
                    document.body.scrollHeight - window.innerHeight
                );
                const pageTop = window.scrollY || docEl.scrollTop || document.body.scrollTop || 0;

                if (pageTrack && pageFill) {
                    if (pageMax <= 1) {
                        pageTrack.classList.remove('is-visible');
                        pageFill.style.height = '0%';
                    } else {
                        pageTrack.classList.add('is-visible');
                        const ratio = Math.min(1, Math.max(0, pageTop / pageMax));
                        pageFill.style.height = `${(ratio * 100).toFixed(2)}%`;
                    }
                }
                ticking = false;
            }

            function scheduleLiquidUpdate() {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(renderPageLiquid);
                }
            }

            window.addEventListener('scroll', scheduleLiquidUpdate, { passive: true });
            window.addEventListener('resize', scheduleLiquidUpdate);
            window.addEventListener('load', renderPageLiquid);
            renderPageLiquid();
        })();
    </script>

    @stack('scripts')
</body>
</html>