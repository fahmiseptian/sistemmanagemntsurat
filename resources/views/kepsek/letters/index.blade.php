@extends('layouts.sms')

@section('title', 'Surat Keluar')

@section('content')
<x-form.page-header
    title="Surat Keluar"
    description="Lihat seluruh surat keluar sekolah. Mode tampilan saja."
/>

<div class="card overflow-hidden p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-600">
            <tr>
                <th class="px-6 py-3 font-medium">No. Surat</th>
                <th class="px-6 py-3 font-medium">Judul</th>
                <th class="px-6 py-3 font-medium">Kategori</th>
                <th class="px-6 py-3 font-medium">Tanggal</th>
                <th class="px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($letters as $letter)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $letter->letter_number }}</td>
                    <td class="px-6 py-4">{{ $letter->displayTitle() }}</td>
                    <td class="px-6 py-4">{{ $letter->category->name }}</td>
                    <td class="px-6 py-4">{{ $letter->letter_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                            @if($letter->status === 'approved') bg-green-100 text-green-700
                            @elseif($letter->status === 'rejected') bg-red-100 text-red-700
                            @elseif($letter->status === 'pending_approval') bg-yellow-100 text-yellow-700
                            @else bg-gray-100 text-gray-700 @endif">
                            {{ $letter->statusLabel() }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('kepsek.letters.show', $letter) }}" class="text-[#2d337a] hover:underline font-medium">Lihat</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada surat keluar.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($letters->hasPages())
        <div class="px-6 py-4 border-t">{{ $letters->links() }}</div>
    @endif
</div>
@endsection
