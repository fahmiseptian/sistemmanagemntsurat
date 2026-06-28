@extends('layouts.sms')

@section('title', 'Detail Permintaan')

@section('content')
<x-form.page-header
    title="Detail Permintaan Surat"
    :description="$request->category->name"
    :back="route('requests.index')"
    backLabel="Riwayat Permintaan"
/>

<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium
            @if($request->status === 'approved') bg-green-100 text-green-700
            @elseif($request->status === 'rejected') bg-red-100 text-red-700
            @elseif($request->status === 'processing') bg-blue-100 text-blue-700
            @else bg-yellow-100 text-yellow-700 @endif">
            {{ $request->statusLabel() }}
        </span>
    </div>

    @if($request->letter && $request->letter->status === 'approved' && $request->letter->hasStampedFile())
        <div class="card mb-4 border-l-4 border-l-green-500">
            <h3 class="text-base font-semibold text-gray-900 mb-1">Surat Cap Basah Siap Diunduh</h3>
            <p class="text-sm text-gray-500 mb-4">
                Surat Anda sudah dicap basah oleh admin. Silakan unduh dokumen final di bawah ini.
            </p>
            <a href="{{ route('letters.download.stamped', $request->letter) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh Surat Cap Basah
            </a>
            <p class="text-xs text-gray-400 mt-3">Diunggah pada {{ $request->letter->stamped_at?->translatedFormat('d F Y H:i') }}</p>
        </div>
    @elseif($request->letter && $request->letter->status === 'approved')
        <x-form.alert type="info" class="mb-4">
            Surat sudah disetujui Kepala Sekolah. Menunggu admin mengunggah surat cap basah — Anda akan bisa mengunduh setelah diunggah.
        </x-form.alert>
    @endif

    <div class="card space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div>
                <div class="text-gray-500 mb-1">Kategori</div>
                <div class="font-medium">{{ $request->category->name }}</div>
            </div>
            <div>
                <div class="text-gray-500 mb-1">Tanggal pengajuan</div>
                <div class="font-medium">{{ $request->created_at->translatedFormat('d F Y H:i') }}</div>
            </div>
        </div>
        <div class="border-t border-gray-100 pt-5">
            <div class="text-gray-500 text-sm mb-1">Alasan / Sebab pembuatan surat</div>
            <div class="text-gray-900 leading-relaxed">{{ $request->reason }}</div>
        </div>
        @if($request->letter)
            <div class="border-t border-gray-100 pt-5 text-sm">
                <div class="text-gray-500 mb-1">Surat terkait</div>
                <div class="font-medium">{{ $request->letter->letter_number }} — {{ $request->letter->displayTitle() }}</div>
                <div class="mt-1">
                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium
                        @if($request->letter->status === 'approved') bg-green-100 text-green-700
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ $request->letter->statusLabel() }}
                    </span>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
