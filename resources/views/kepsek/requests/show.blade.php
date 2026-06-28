@extends('layouts.sms')

@section('title', 'Detail Surat Masuk')

@section('content')
<x-form.page-header
    title="Detail Permintaan Surat"
    :description="$request->category->name"
    :back="route('kepsek.requests.index')"
    backLabel="Daftar Surat Masuk"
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
        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">Hanya lihat</span>
    </div>

    <div class="card space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div>
                <div class="text-gray-500 mb-1">Pemohon</div>
                <div class="font-medium">{{ $request->user->name }}</div>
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
            <div class="border-t border-gray-100 pt-5">
                <a href="{{ route('kepsek.letters.show', $request->letter) }}" class="inline-flex items-center gap-2 text-[#2d337a] hover:underline font-medium text-sm">
                    Lihat surat keluar terkait
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
