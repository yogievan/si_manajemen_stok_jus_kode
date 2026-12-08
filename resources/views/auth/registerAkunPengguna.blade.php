@extends('layout.dashboard')
@section('web_title', 'Inventory Control - Register Akun Pengguna')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Register Akun Pengguna')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
    <div class="w-full">
        @if (session('success'))
            <div class="mb-4 flex items-center gap-3 p-3.5 text-sm text-green-800 border border-green-300 rounded-xl bg-green-50" role="alert">
                <i class="fas fa-check-circle text-lg shrink-0"></i>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 flex items-start gap-3 p-3.5 text-sm text-red-800 border border-red-300 rounded-xl bg-red-50" role="alert">
                <i class="fas fa-exclamation-circle text-lg mt-0.5 shrink-0"></i>
                <div class="space-y-0.5">
                    @foreach ($errors->all() as $item)
                        <p>{{ $item }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="bg-white border border-gray-200 rounded-[15px] p-5 shadow-sm">
            <div class="mb-5">
                <h3 class="text-2xl font-bold text-[#565725]">Buat Akun</h3>
                <p class="mt-1 text-sm text-gray-600">Lengkapi data pengguna baru di bawah ini.</p>
            </div>

            <form action="{{ route('inventoryControl.registerAkun.tambah') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="nama_pengguna" class="block text-[15px] text-[#565725] font-semibold mb-1">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#565725]">
                            <i class="fas fa-id-card text-[18px]"></i>
                        </span>
                        <input id="nama_pengguna" type="text" name="nama_pengguna" value="{{ old('nama_pengguna') }}" placeholder="Nama lengkap" required class="pl-11 pr-4 py-2.5 bg-white border @error('nama_pengguna') border-red-500 @else border-[#565725] @enderror rounded-md w-full text-sm text-gray-800 font-normal focus:outline-none focus:ring-2 focus:ring-[#565725] focus:border-[#565725]">
                    </div>
                </div>

                <div>
                    <label for="username" class="block text-[15px] text-[#565725] font-semibold mb-1">
                        Username
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#565725]">
                            <i class="fas fa-user text-[18px]"></i>
                        </span>
                        <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="Username" required class="pl-11 pr-4 py-2.5 bg-white border @error('username') border-red-500 @else border-[#565725] @enderror rounded-md w-full text-sm text-gray-800 font-normal focus:outline-none focus:ring-2 focus:ring-[#565725] focus:border-[#565725]">
                    </div>
                </div>

                <div>
                    <label for="jabatan" class="block text-[15px] text-[#565725] font-semibold mb-1">
                        Jabatan Kerja / Role
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#565725]">
                            <i class="fas fa-briefcase text-[18px]"></i>
                        </span>
                        <select id="jabatan" name="jabatan" required class="pl-11 pr-4 py-2.5 bg-white border @error('jabatan')  @else border-[#565725] @enderror rounded-md w-full text-sm text-gray-800 font-normal focus:outline-none focus:ring-2 focus:ring-[#565725] focus:border-[#565725]">
                            <option value="" disabled {{ old('jabatan') ? '' : 'selected' }}>Pilih jabatan</option>
                            <option value="inventoryControl" {{ old('jabatan') == 'inventoryControl' ? 'selected' : '' }}>Inventory Control</option>
                            <option value="storeManager" {{ old('jabatan') == 'storeManager' ? 'selected' : '' }}>Store Manager</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-[15px] text-[#565725] font-semibold mb-1">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-[#565725]">
                            <i class="fa-solid fa-lock text-[18px]"></i>
                        </span>
                        <input id="password" type="password" name="password" placeholder="Password" required class="pl-11 pr-4 py-2.5 bg-white border @error('password') border-red-500 @else border-[#565725] @enderror rounded-md w-full text-sm text-gray-800 font-normal focus:outline-none focus:ring-2 focus:ring-[#565725] focus:border-[#565725]">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" style="background-color: #565725;" class="w-full bg-[#565725] text-white font-semibold py-2.5 px-4 rounded-[15px] hover:opacity-90 cursor-pointer flex items-center justify-center gap-2">
                        <i class="fas fa-plus-circle text-[15px]"></i>
                        <span>Register Akun</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-[15px] p-5 shadow-sm">
        <div class="mb-4">
            <h3 class="text-xl font-bold text-[#565725]">Daftar Akun Pengguna</h3>
            <p class="mt-1 text-sm text-gray-600">Akun yang terdaftar pada sistem.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-700 border border-gray-200 rounded-lg overflow-hidden">
                <thead style="background-color: #565725;" class="bg-[#565725] text-white text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Jabatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @if(isset($users) && $users->count() > 0)
                        @foreach($users as $index => $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2.5">{{ method_exists($users, 'firstItem') ? $users->firstItem() + $index : $index + 1 }}</td>
                                <td class="px-4 py-2.5 font-medium text-gray-900">{{ $user->nama_pengguna }}</td>
                                <td class="px-4 py-2.5">{{ $user->username }}</td>
                                <td class="px-4 py-2.5">{{ $user->jabatan }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                No Record Data.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if(isset($users) && method_exists($users, 'links'))
            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection