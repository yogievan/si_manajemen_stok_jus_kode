<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Sistem Informasi Stock Management Jus Kode Jogja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
</head>
<body class="bg-white font-sans min-h-screen flex flex-col text-[#565725]">
    {{-- Header --}}
    <header class="bg-white shadow-sm border border-[#EEEEEE] rounded-full mx-3 mt-3 px-4 py-2.5 flex items-center">
        <img src="{{ asset('assets/logo/logo.jpg') }}" alt="Logo Jus Kode Jogja" class="w-[45px] h-[45px] object-cover rounded-full shadow-md">
        <span class="ml-3 font-bold text-[18px] text-[#565725]">JUS KODE JOGJA</span>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-1 flex items-center w-full px-3 py-4">
        <div class="grid grid-cols-1 md:grid-cols-2 w-full max-w-6xl mx-auto rounded-[30px] overflow-hidden border border-[#565725] shadow-sm">
            {{-- Kolom Kiri --}}
            <div class="bg-[#565725] text-white p-8 md:p-10 flex flex-col justify-center">
                <h1 class="text-3xl md:text-4xl font-bold">Let's Get Started</h1>
                <p class="mt-2 text-sm md:text-base text-gray-100 leading-relaxed">
                    Sistem stock management untuk Jus Kode Jogja. Dirancang untuk mengelola stok bahan baku.
                    <b class="text-white">Ayo atur kebutuhan mu!</b>
                </p>
                <div class="mt-4">
                    <a href="https://juskode.id/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-sm hover:underline">
                        <span>Tentang Jus Kode</span>
                        <i class="fas fa-arrow-circle-right text-[14px]"></i>
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan (Form Login) --}}
            <div class="bg-white text-[#565725] p-8 md:p-10 flex flex-col justify-center">
                <div class="w-full max-w-md mx-auto">
                    <div class="mb-6">
                        <h2 class="text-3xl md:text-4xl font-bold">Sign In</h2>
                        <p class="mt-1 text-sm text-gray-600">Ayo masuk ke akun mu!</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 flex items-center gap-3 p-3.5 text-sm text-red-800 border border-red-300 rounded-xl bg-red-50" role="alert">
                            <i class="fas fa-exclamation-circle text-lg shrink-0"></i>
                            <div>
                                @foreach ($errors->all() as $item)
                                    <p>{{ $item }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form action="#" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="username" class="block text-[16px] text-[#565725] font-semibold mb-1">
                                Username
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#565725]">
                                    <i class="fas fa-user text-[18px]"></i>
                                </span>
                                <input
                                    id="username"
                                    type="text"
                                    name="username"
                                    value="{{ old('username') }}"
                                    placeholder="Username"
                                    required
                                    class="pl-11 pr-4 py-2.5 bg-white border border-[#565725] rounded-full w-full text-sm text-gray-800 font-normal focus:outline-none focus:ring-2 focus:ring-[#565725] focus:border-[#565725]"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-[16px] text-[#565725] font-semibold mb-1">
                                Password
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#565725]">
                                    <i class="fa-solid fa-lock text-[18px]"></i>
                                </span>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    placeholder="Password"
                                    required
                                    class="pl-11 pr-4 py-2.5 bg-white border border-[#565725] rounded-full w-full text-sm text-gray-800 font-normal focus:outline-none focus:ring-2 focus:ring-[#565725] focus:border-[#565725]"
                                >
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full bg-[#565725] text-white font-semibold p-2.5 rounded-xl hover:bg-[#45461a] cursor-pointer">
                                Let's Start
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="mx-3 mt-4 bg-[#0F0F0F] rounded-t-[30px] text-center py-2.5 px-4 text-white text-sm">
        @php
            $year = date('Y');
        @endphp
        &copy; {{ $year }} Sistem Informasi Stock Management Jus Kode Jogja
    </footer>
</body>
</html>
