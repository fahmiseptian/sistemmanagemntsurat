@extends('layouts.sms')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Kelola Pengguna</h1>
        <p class="text-gray-500 mt-1 text-sm">Buat dan kelola akun Admin, Kepala Sekolah, Guru, dan Orang Tua.</p>
    </div>
    <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-[#2d337a] hover:bg-[#252b66] text-white font-medium rounded-lg transition text-sm shrink-0">
        + Tambah Pengguna
    </a>
</div>

@if($hasKepalaSekolah)
    <div class="mb-4 rounded-lg bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 text-sm">
        Akun Kepala Sekolah sudah terdaftar. Hanya boleh ada satu Kepala Sekolah dalam sistem.
    </div>
@endif

<div class="card overflow-hidden p-0">
    <div class="px-6 py-4 border-b bg-gray-50 flex flex-wrap items-center gap-3">
        <span class="text-sm font-medium text-gray-600">Filter peran:</span>
        <a href="{{ route('users.index') }}" class="px-3 py-1 rounded-full text-xs font-medium transition {{ !request('role') ? 'bg-[#2d337a] text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
            Semua
        </a>
        @foreach($roles as $value => $label)
            <a href="{{ route('users.index', ['role' => $value]) }}" class="px-3 py-1 rounded-full text-xs font-medium transition {{ request('role') === $value ? 'bg-[#2d337a] text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-600">
            <tr>
                <th class="px-6 py-3 font-medium">Nama</th>
                <th class="px-6 py-3 font-medium">Email</th>
                <th class="px-6 py-3 font-medium">Peran</th>
                <th class="px-6 py-3 font-medium">Terdaftar</th>
                <th class="px-6 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">
                        {{ $user->name }}
                        @if($user->id === auth()->id())
                            <span class="text-xs text-gray-400">(Anda)</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        @php
                            $badgeClass = match($user->role) {
                                'admin' => 'bg-purple-100 text-purple-700',
                                'kepala_sekolah' => 'bg-blue-100 text-blue-700',
                                'guru' => 'bg-green-100 text-green-700',
                                'orang_tua' => 'bg-amber-100 text-amber-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                            {{ $user->roleLabel() }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('users.edit', $user) }}" class="text-indigo-600 hover:underline">Edit</a>
                        @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Belum ada pengguna. Klik "Tambah Pengguna" untuk membuat akun baru.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())
        <div class="px-6 py-4 border-t">{{ $users->links() }}</div>
    @endif
</div>
@endsection
