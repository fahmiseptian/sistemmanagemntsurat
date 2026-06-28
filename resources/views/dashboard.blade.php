@extends('layouts.sms')

@section('title', 'Dashboard')

@section('content')
@if(auth()->user()->isKepalaSekolah())
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Kepala Sekolah</h1>
        <p class="text-gray-500 mt-1 text-sm max-w-2xl">
            Ringkasan surat keluar dan status persetujuan tanda tangan Anda. Angka periode dihitung dari tanggal surat (keluar) dan tanggal persetujuan (disetujui).
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-violet-500">
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total_letters'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Surat keluar</div>
            <div class="text-xs text-gray-400 mt-0.5">Total surat tercatat</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-green-500">
            <div class="text-3xl font-bold text-green-600">{{ $stats['approved'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Disetujui</div>
            <div class="text-xs text-gray-400 mt-0.5">Tanda tangan aktif pada cetak/PDF</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-amber-500">
            <div class="text-3xl font-bold text-amber-500">{{ $stats['pending_approval'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Menunggu persetujuan</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-red-500">
            <div class="text-3xl font-bold text-red-500">{{ $stats['rejected'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Ditolak</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-base font-semibold text-gray-900">Surat keluar per periode</h2>
            <p class="text-xs text-gray-400 mt-0.5 mb-5">Berdasarkan tanggal surat</p>
            <div class="space-y-4">
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-600">Hari ini</span>
                    <span class="text-sm font-bold text-gray-900">{{ $periodLetters['today'] }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-600">Minggu ini</span>
                    <span class="text-sm font-bold text-gray-900">{{ $periodLetters['week'] }}</span>
                </div>
                <div class="flex items-center justify-between py-2">
                    <span class="text-sm text-gray-600">Tahun {{ now()->year }}</span>
                    <span class="text-sm font-bold text-gray-900">{{ $periodLetters['year'] }}</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-base font-semibold text-gray-900">Surat disetujui per periode</h2>
            <p class="text-xs text-gray-400 mt-0.5 mb-5">Berdasarkan tanggal persetujuan Anda</p>
            <div class="space-y-4">
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-600">Hari ini</span>
                    <span class="text-sm font-bold text-green-600">{{ $periodApproved['today'] }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-sm text-gray-600">Minggu ini</span>
                    <span class="text-sm font-bold text-green-600">{{ $periodApproved['week'] }}</span>
                </div>
                <div class="flex items-center justify-between py-2">
                    <span class="text-sm text-gray-600">Tahun {{ now()->year }}</span>
                    <span class="text-sm font-bold text-green-600">{{ $periodApproved['year'] }}</span>
                </div>
            </div>
        </div>
    </div>

    @if($stats['pending_approval'] > 0)
        <div class="mt-6 bg-amber-50 border border-amber-200 rounded-xl p-4 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-amber-800">Ada {{ $stats['pending_approval'] }} surat menunggu persetujuan tanda tangan Anda.</p>
            </div>
            <a href="{{ route('approvals.index') }}" class="shrink-0 ml-4 px-4 py-2 bg-[#2d337a] hover:bg-[#252b66] text-white text-sm font-medium rounded-lg transition">
                Lihat Surat
            </a>
        </div>
    @endif

@elseif(auth()->user()->isAdmin())
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Admin</h1>
        <p class="text-gray-500 mt-1 text-sm">Selamat datang, {{ auth()->user()->name }}. Kelola surat dan permintaan dari sini.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-violet-500">
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total_letters'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Total Surat</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-blue-500">
            <div class="text-3xl font-bold text-blue-600">{{ $stats['total_categories'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Kategori Surat</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-amber-500">
            <div class="text-3xl font-bold text-amber-500">{{ $stats['pending_requests'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Permintaan Pending</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-orange-500">
            <div class="text-3xl font-bold text-orange-500">{{ $stats['pending_approval'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Menunggu Persetujuan</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Menu Cepat</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('letters.create') }}" class="px-5 py-2.5 bg-[#2d337a] hover:bg-[#252b66] text-white font-medium rounded-lg transition text-sm">Buat Surat Baru</a>
            <a href="{{ route('letters.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700 transition">Daftar Surat</a>
            <a href="{{ route('categories.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700 transition">Kategori Surat</a>
            <a href="{{ route('users.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700 transition">Kelola Pengguna</a>
        </div>
    </div>

@else
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-500 mt-1 text-sm">Selamat datang, {{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-violet-500">
            <div class="text-3xl font-bold text-gray-900">{{ $stats['my_requests'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Total Permintaan</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-amber-500">
            <div class="text-3xl font-bold text-amber-500">{{ $stats['pending'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Menunggu Proses</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4 border-l-green-500">
            <div class="text-3xl font-bold text-green-600">{{ $stats['approved'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">Disetujui</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-base font-semibold text-gray-900 mb-4">Menu Cepat</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('requests.create') }}" class="px-5 py-2.5 bg-[#2d337a] hover:bg-[#252b66] text-white font-medium rounded-lg transition text-sm">Ajukan Permintaan Surat</a>
            <a href="{{ route('requests.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium text-gray-700 transition">Riwayat Permintaan</a>
        </div>
    </div>
@endif
@endsection
