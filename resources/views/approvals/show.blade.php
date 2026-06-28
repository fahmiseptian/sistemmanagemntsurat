@extends('layouts.sms')

@section('title', 'Detail Persetujuan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Detail Surat</h1>
    <p class="text-gray-500">{{ $letter->letter_number }} — {{ $letter->displayTitle() }}</p>
</div>

<div class="card mb-6">
    <div class="grid grid-cols-2 gap-4 text-sm mb-6">
        <div><span class="text-gray-500">Kategori:</span> {{ $letter->category->name }}</div>
        <div><span class="text-gray-500">Tanggal:</span> {{ $letter->letter_date->translatedFormat('d F Y') }}</div>
        <div><span class="text-gray-500">Dibuat oleh:</span> {{ $letter->user->name }}</div>
    </div>
    <div class="border rounded-lg p-6 bg-white prose max-w-none letter-preview">
        @php
            $previewContent = auth()->user()->signature_path
                ? \App\Services\SignatureService::embedInContent($letter->content, auth()->user()->signature_path, removeExisting: true)
                : $letter->content;
        @endphp
        {!! $previewContent !!}
    </div>
    @if(auth()->user()->signature_path)
        <p class="text-xs text-gray-500 mt-3">Pratinjau dengan tanda tangan digital Anda di posisi Kepala Sekolah.</p>
    @else
        <p class="text-xs text-amber-600 mt-3">Unggah tanda tangan digital terlebih dahulu sebelum menyetujui surat.</p>
    @endif
</div>

<div class="flex flex-wrap gap-3">
    <form action="{{ route('approvals.approve', $letter) }}" method="POST" onsubmit="return confirm('Setujui surat ini? Tanda tangan akan ditempelkan otomatis.')">
        @csrf
        <button type="submit" class="btn-primary" {{ auth()->user()->signature_path ? '' : 'disabled' }}>Setujui Surat</button>
    </form>
    <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')" class="btn-danger">Tolak</button>
    <a href="{{ route('approvals.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50">Kembali</a>
</div>

<div id="rejectModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl p-6 max-w-md w-full">
        <h3 class="font-semibold mb-4">Tolak Surat</h3>
        <form action="{{ route('approvals.reject', $letter) }}" method="POST">
            @csrf
            <label class="form-label">Alasan penolakan</label>
            <textarea name="rejection_note" rows="3" required class="form-input mb-4"></textarea>
            <div class="flex gap-3">
                <button type="submit" class="btn-danger">Tolak</button>
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="px-5 py-2.5 border rounded-lg">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection
