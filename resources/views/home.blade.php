@extends('layouts.app')

@section('title', 'Satik Cafe — Kedai Kopi & Ruang Kreatif')

@section('content')
@php
    $initialTableNumber = isset($selectedTable) && $selectedTable
        ? $selectedTable->table_number
        : (request()->query('table') ?: '01');

    $allMenuHref = \Illuminate\Support\Facades\Route::has('public.all-menu')
        ? route('public.all-menu', ['table' => $initialTableNumber])
        : url('/menu?table=' . $initialTableNumber);
@endphp

<!-- HeroMain Section -->
<section class="flex items-center w-full max-w-[1720px] mx-auto px-4 sm:px-8 md:px-14 lg:px-20 py-6 lg:py-16">
    <div class="w-full grid grid-cols-12 items-center gap-6 lg:gap-0 relative">
        <div class="col-span-12 lg:col-span-7 xl:col-span-6 z-10 pt-2 pb-4 text-center lg:text-left">
            <span class="inline-block px-3.5 py-1.5 rounded-full bg-red-900 text-red-100 text-xs font-bold uppercase tracking-wider mb-3">
                Meja Aktif: <span id="tableNumberLabel">{{ $initialTableNumber }}</span> (Otomatis dari QR)
            </span>
            <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl lg:text-[62px] xl:text-[68px] leading-[1.12] tracking-tight mb-4 sm:mb-6">
                <span class="font-extrabold text-red-700">Make</span>
                <span class="font-semibold text-stone-900"> your day</span><br/>
                <span class="font-extrabold text-red-700">great</span>
                <span class="font-medium text-stone-900"> with our </span>
                <span class="font-extrabold text-red-700">coffee!</span>
            </h1>
            <p class="font-body text-xs sm:text-sm lg:text-base text-stone-600 max-w-lg mx-auto lg:mx-0 leading-relaxed mb-6 sm:mb-8">
                Nomor meja Anda sudah terbaca otomatis dari pemindaian QR Code. Silakan pilih menu terlaris kami di bawah, masukkan ke keranjang, dan nikmati pesanan mandiri tanpa antre.
            </p>
            <div class="flex items-center justify-center lg:justify-start">
                <a class="inline-flex items-center justify-center px-7 sm:px-9 py-3 sm:py-3.5 rounded-lg bg-red-800 hover:bg-red-900 text-white text-sm sm:text-base font-medium tracking-wide shadow-lg transition-all" href="#menu">
                    Pilih Menu Unggulan
                </a>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-5 xl:col-span-6 relative flex items-center justify-center">
            <div class="relative w-full max-w-[300px] sm:max-w-[400px] lg:max-w-[580px] animate-gentle-float">
                <img
                    alt="Coffee cup Satik Cafe"
                    class="coffee-focal-shadow w-full h-auto object-contain select-none"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCNj9nk2sfl0yrD6QF_OG2Jd86xnrH4ZvzHAlXQcq58-EPpbli3QNMijLlYEPK_tvvawislu3pHEtLaDExVsUKLY0U69sGTxpQojqNkt563qXLci1VBrMy62IB5Rbla3ByAFLHQb7FktQTfh5Mb0dfxdLn-14_3sFYz5IhXXHWV1J9QL95cR2jEwxJ8Ycdh30Qy3QbPOr89QCtT34IclSAX1FgODyJVXqcpch8ZNTIY0ELb4p35OcVn"
                />
            </div>
        </div>
    </div>
</section>

<!-- Katalog Menu Unggulan / Terlaris dari Database -->
<section id="menu" class="py-16 px-4 sm:px-6 md:px-14 lg:px-20 max-w-[1720px] mx-auto w-full bg-white/95 backdrop-blur-sm rounded-t-[30px] sm:rounded-t-[40px] shadow-sm border-t border-red-100">
    <div class="text-center space-y-2 mb-10 sm:mb-12">
        <span class="text-xs font-bold uppercase tracking-widest text-red-700">Menu Terlaris &amp; Unggulan</span>
        <h2 class="font-heading font-bold text-2xl sm:text-4xl text-stone-900">Pilihan Favorit Pelanggan</h2>
        <p class="text-xs sm:text-sm text-stone-600">Berikut adalah menu terlaris yang diracik khusus untuk Anda.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @if(isset($featuredProducts) && $featuredProducts->isNotEmpty())
            @foreach($featuredProducts as $product)
                @php
                    $categoryName = $product->category->name ?? 'Menu';
                    $price = (int) ($product->selling_price ?? 0);
                @endphp
                <div class="bg-red-50/50 rounded-2xl border border-red-200/70 shadow-sm overflow-hidden flex flex-col justify-between transition-all hover:shadow-md hover:border-red-300">
                    <div>
                        <div class="h-40 bg-red-100/60 flex items-center justify-center overflow-hidden relative">
                            @if(!empty($product->image))
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-red-100 to-red-200/80 text-red-900 font-heading font-bold text-xs">
                                    {{ $categoryName }}
                                </div>
                            @endif
                        </div>
                        <div class="p-4 space-y-1.5">
                            <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-lg bg-red-800 text-red-50">
                                {{ $categoryName }}
                            </span>
                            <h3 class="font-heading font-bold text-base text-stone-900 line-clamp-1">{{ $product->name }}</h3>
                            <p class="text-xs text-stone-600 line-clamp-2">{{ $product->description ?? 'Racikan spesial khas Satik Cafe.' }}</p>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-red-100/50 border-t border-red-200/60 flex items-center justify-between">
                        <span class="font-mono font-extrabold text-sm text-red-950">Rp {{ number_format($price, 0, ',', '.') }}</span>
                        <button type="button" onclick="addToCart('{{ $product->id }}', '{{ addslashes($product->name) }}', {{ $price }})" class="px-3 py-1.5 rounded-xl bg-red-800 hover:bg-red-900 text-white text-[11px] font-bold transition-all shadow cursor-pointer">
                            + Tambah
                        </button>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-span-full text-center py-10 text-stone-500 italic">
                Belum ada data menu unggulan di database.
            </div>
        @endif
    </div>

    <!-- Tombol Lihat Menu Lengkap -->
    <div class="mt-12 text-center">
        <a href="{{ $allMenuHref }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl bg-white hover:bg-red-50 border-2 border-red-800 text-red-900 font-bold text-xs tracking-wider uppercase shadow transition-all cursor-pointer">
            <span>Lihat Menu Lengkap</span>
            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
        </a>
    </div>
</section>
@endsection