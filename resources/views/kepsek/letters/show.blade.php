@extends('layouts.sms')

@section('title', 'Detail Surat Keluar')

@section('content')
<x-form.page-header
    :title="$letter->displayTitle()"
    :description="$letter->letter_number . ' — ' . $letter->category->name"
    :back="route('kepsek.letters.index')"
    backLabel="Daftar Surat Keluar"
/>

<div class="flex items-center gap-3 mb-6">
    <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium
        @if($letter->status === 'approved') bg-green-100 text-green-700
        @elseif($letter->status === 'rejected') bg-red-100 text-red-700
        @else bg-yellow-100 text-yellow-700 @endif">
        {{ $letter->statusLabel() }}
    </span>
    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">Hanya lihat</span>
</div>

@php $letter->load('letterRequest.user'); @endphp

@if($letter->status === 'approved')
    <div class="card mb-4 border-l-4 border-l-green-500">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Unduh Surat</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('letters.download', $letter) }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh PDF
            </a>
            <a href="{{ route('letters.print', $letter) }}" target="_blank" class="btn-secondary">Pratinjau PDF</a>
        </div>
    </div>
@endif

<div class="card mb-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm mb-6">
        <div><span class="text-gray-500">Tanggal surat:</span> <span class="font-medium">{{ $letter->letter_date->translatedFormat('d F Y') }}</span></div>
        <div><span class="text-gray-500">Dibuat oleh:</span> <span class="font-medium">{{ $letter->user->name }}</span></div>
        @if($letter->approver)
            <div><span class="text-gray-500">Disetujui oleh:</span> <span class="font-medium">{{ $letter->approver->name }}</span></div>
            <div><span class="text-gray-500">Tanggal persetujuan:</span> <span class="font-medium">{{ $letter->approved_at?->translatedFormat('d F Y H:i') }}</span></div>
        @endif
    </div>
    <div class="border rounded-lg p-6 bg-white prose max-w-none letter-preview">
        {!! $letter->renderedContent() !!}
    </div>
</div>
@endsection

@push('styles')
<style>
.letter-preview table { width: 100%; }
.letter-preview td { vertical-align: top; }
</style>
@endpush
