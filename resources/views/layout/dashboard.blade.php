<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        @yield('web_title', 'Untitled Page')
    </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    {{-- fontawesome css --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    {{-- font poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital@0;1&display=swap" rel="stylesheet">

    {{-- favicon --}}
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    {{-- flowbite css --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />

    @stack('styles')
</head>
<body class="bg-gray-100 font-sans min-h-screen flex flex-col">
    <!-- WRAPPER UTAMA (SIDEBAR + CONTENT) -->
    <div class="grid grid-cols-6 flex-1 lg:min-h-0">

        <!-- SIDEBAR -->
        <aside class="p-2 bg-[#565725] mr-1.5 lg:overflow-y-auto">
            <div class="flex p-3 justify-center items-center">
                <div class="flex-none">
                    <img src="{{ asset('assets/logo/logo.jpg') }}" alt="icons" class="w-[70px] h-[70px] object-cover rounded-full shadow-md">
                </div>
                <div class="flex-1 my-auto ml-2 font-bold text-[18px] text-white">
                    JUS KODE JOGJA
                </div>
            </div>

            <p class="mt-6 text-[#9e9e4e] font-semibold">Menu</p>
            <p class="mt-2 h-[2px] bg-[#9e9e4e] border-0"></p>

            <div class="mt-4">
                @yield('menu')
            </div>
        </aside>

        <!-- CONTENT -->
        <div class="col-span-5 flex flex-col lg:overflow-hidden">

            <!-- TOP BAR -->
            <div class="bg-white rounded-[15px] border min-h-15 m-1.5 px-3 py-2 shrink-0">
                <div class="flex items-center gap-2">
                    <div class="flex-auto font-bold text-[#565725] my-auto text-[20px]">
                        @yield('name_page')
                    </div>

                    <div class="flex-none w-[300px] text-[#565725] my-auto">
                        <div class="grid grid-rows-2 text-right">
                            <div class="text-[14px] font-bold">
                                {{ auth()->user()->nama_pengguna ?? '-' }}
                            </div>
                            <div class="text-[10px]">
                                {{ auth()->user()->jabatan ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="flex-none w-[40px] my-auto">
                        <i class="fas fa-user-circle text-[40px] text-[#565725]"></i>
                    </div>

                    <div class="flex-none my-auto ml-2 border-l pl-3">
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 p-3 rounded-full text-white hover:bg-red-800 focus:ring-4 focus:ring-red-300 cursor-pointer"
                                onclick="return confirm('Apakah kamu mau Logout?')">
                                <i class="fas fa-power-off w-[25px]"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MAIN CONTENT -->
            <main class="flex-1 lg:overflow-y-auto px-1.5 pb-1.5">
                @yield('optional_content')
                @yield('graph_content')

                <div class="p-3 bg-white rounded-[15px] border h-full">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- FOOTER (Membentang penuh di bagian bawah) -->
    <footer class="bg-[#0F0F0F] text-center py-2 px-4 text-white text-sm shrink-0">
        @php
            $year = date('Y');
        @endphp
        &copy; {{ $year }} Sistem Informasi Stock Management Jus Kode Jogja
    </footer>

    {{-- flowbite js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <!-- Tambahkan jQuery (Wajib untuk Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Tambahkan CSS & JS Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    @include('sweetalert::alert')
    <script>
        document.addEventListener('click', function(e){
            const btn = e.target.closest('[data-confirm-delete]');
            if(!btn) return;
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if(result.isConfirmed){
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = btn.href;
                    let csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = "{{ csrf_token() }}";
                    let method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';
                    form.appendChild(csrf);
                    form.appendChild(method);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    </script>

    <script>
        function confirmLogout(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin logout?',
                text: 'Sesi Anda akan diakhiri.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
