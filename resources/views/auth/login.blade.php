<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — SMS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col items-center justify-center px-4 font-sans bg-[#f8f9fa]">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="mx-auto w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-md mb-4 overflow-hidden border border-gray-100">
                <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo SDN Periuk 1" class="w-12 h-12 object-contain">
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Sistem Manajemen Surat</h1>
            <p class="text-sm text-gray-500 mt-1">SDN Periuk 1</p>
        </div>

        <div class="form-card shadow-lg">
            <div class="form-card-header text-center">
                <h2 class="text-lg font-bold text-gray-900">Masuk ke Akun</h2>
                <p class="text-sm text-gray-500 mt-0.5">Gunakan email dan kata sandi yang diberikan admin</p>
            </div>

            <div class="form-card-body">
                @if ($errors->any())
                    <div class="form-alert bg-red-50 border border-red-100 text-red-800 mb-5">
                        <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <x-form.group label="Email" for="email" name="email" required>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="form-input @error('email') form-input-error @enderror"
                            placeholder="nama@email.com">
                    </x-form.group>

                    <x-form.group label="Password" for="password" name="password" required>
                        <input id="password" type="password" name="password" required
                            class="form-input @error('password') form-input-error @enderror"
                            placeholder="••••••••">
                    </x-form.group>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#2d337a] focus:ring-[#2d337a]/20">
                            Ingat saya
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-[#2d337a] hover:underline">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center py-3 mt-2">
                        Masuk
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center text-gray-400 text-xs mt-8">&copy; {{ date('Y') }} SMS — SDN Periuk 1</p>
    </div>
</body>
</html>
