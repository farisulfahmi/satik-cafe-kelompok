<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>Login Staf — Satik Cafe</title>

    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Montserrat:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-script { font-family: 'Dancing Script', cursive; }
        .font-heading { font-family: 'Montserrat', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-red-50/50 text-stone-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-red-200/80 shadow-xl p-6 sm:p-8 space-y-6">
        <div class="text-center space-y-1">
            <span class="font-script text-3xl font-bold text-red-900">Satik Cafe</span>
            <h1 class="font-heading text-xl font-bold text-stone-900">Login Staf &amp; Admin</h1>
            <p class="text-xs text-stone-500">Masuk menggunakan akun terdaftar di sistem.</p>
        </div>

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-stone-700 mb-1">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-red-700"
                    placeholder="owner@satikcafe.test"
                />
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-stone-700 mb-1">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-red-700"
                    placeholder="••••••••"
                />
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-stone-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-stone-300 text-red-800 focus:ring-red-700"/>
                    <span>Ingat saya</span>
                </label>

                <a href="{{ url('/') }}" class="font-semibold text-red-800 hover:underline">
                    Kembali ke beranda
                </a>
            </div>

            <button
                type="submit"
                class="w-full py-3 rounded-xl bg-red-800 hover:bg-red-900 text-white text-xs font-bold shadow transition-colors cursor-pointer"
            >
                Masuk
            </button>
        </form>
    </div>
</body>
</html>