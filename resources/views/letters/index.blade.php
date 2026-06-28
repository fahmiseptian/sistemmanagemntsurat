@extends('layouts.sms')

@section('title', 'Kelola Surat')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Kelola Surat</h1>
    <a href="{{ route('letters.create') }}" class="btn-primary">+ Buat Surat</a>
</div>

@if(isset($pendingRequests) && $pendingRequests->count())
<div class="card mb-6 border-l-4 border-l-yellow-400">
    <h2 class="font-semibold text-gray-900 mb-4">Permintaan Surat Menunggu Diproses</h2>
    <div class="space-y-3">
        @foreach($pendingRequests as $req)
            <div class="flex flex-wrap items-center justify-between gap-3 p-3 bg-yellow-50 rounded-lg">
                <div>
                    <div class="font-medium">{{ $req->category->name }}</div>
                    <div class="text-sm text-gray-600">{{ $req->user->name }} — {{ Str::limit($req->reason, 80) }}</div>
                </div>
                <form action="{{ route('requests.process', $req) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary text-sm">Proses Permintaan</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="card overflow-hidden p-0">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-6 py-3 font-medium">No. Surat</th>
                    <th class="px-6 py-3 font-medium">Judul</th>
                    <th class="px-6 py-3 font-medium">Kategori</th>
                    <th class="px-6 py-3 font-medium">Tanggal</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium">Cap Basah</th>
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
                            @if($letter->status === 'approved')
                                @if($letter->hasStampedFile())
                                    <span class="text-green-600 text-xs font-medium">Sudah diunggah</span>
                                @else
                                    <span class="text-amber-600 text-xs font-medium">Menunggu upload</span>
                                @endif
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('letters.show', $letter) }}" class="text-indigo-600 hover:underline">Lihat</a>
                            @if($letter->status === 'approved')
                                <a href="{{ route('letters.download', $letter) }}" class="text-[#2d337a] hover:underline">PDF</a>
                            @endif
                            @if($letter->status !== 'approved')
                                <a href="{{ route('letters.edit', $letter) }}" class="text-gray-600 hover:underline">Edit</a>
                            @endif
                            <form action="{{ route('letters.destroy', $letter) }}" method="POST" class="inline" onsubmit="return confirm('Hapus surat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada surat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($letters->hasPages())
        <div class="px-6 py-4 border-t">{{ $letters->links() }}</div>
    @endif
</div>
@endsection
