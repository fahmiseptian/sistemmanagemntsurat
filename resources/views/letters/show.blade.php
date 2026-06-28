@extends('layouts.sms')

@section('title', 'Detail Surat')

@section('content')
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">{{ $letter->displayTitle() }}</h1>
        <p class="text-gray-500">{{ $letter->letter_number }} — {{ $letter->category->name }}</p>
    </div>
    <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium
        @if($letter->status === 'approved') bg-green-100 text-green-700
        @elseif($letter->status === 'rejected') bg-red-100 text-red-700
        @else bg-yellow-100 text-yellow-700 @endif">
        {{ $letter->statusLabel() }}
    </span>
</div>

@php $letter->load('letterRequest.user'); @endphp
@include('letters.partials.documents')

<div class="card mb-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm mb-6">
        <div><span class="text-gray-500">Tanggal:</span> {{ $letter->letter_date->translatedFormat('d F Y') }}</div>
        <div><span class="text-gray-500">Dibuat oleh:</span> {{ $letter->user->name }}</div>
        @if($letter->letterRequest)
            <div><span class="text-gray-500">Pemohon:</span> {{ $letter->letterRequest->user->name }}</div>
        @endif
        @if($letter->approver)
            <div><span class="text-gray-500">Disetujui oleh:</span> {{ $letter->approver->name }}</div>
            <div><span class="text-gray-500">Tanggal persetujuan:</span> {{ $letter->approved_at?->translatedFormat('d F Y H:i') }}</div>
        @endif
    </div>
    <div class="border rounded-lg p-6 bg-white prose max-w-none letter-preview">
        {!! $letter->renderedContent() !!}
    </div>
</div>

<div class="flex gap-3">
    <a href="{{ route('letters.index') }}" class="btn-secondary">Kembali</a>
    @if($letter->status !== 'approved')
        <a href="{{ route('letters.edit', $letter) }}" class="btn-primary">Edit</a>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('stampedFile')?.addEventListener('change', function() {
    const el = document.getElementById('stampedFileName');
    if (this.files[0]) {
        el.textContent = this.files[0].name;
        el.classList.remove('hidden');
    } else {
        el.classList.add('hidden');
    }
});
</script>
@endpush
