@extends('layouts.sms')

@section('title', 'Permintaan Surat')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Permintaan Surat</h1>
    <a href="{{ route('requests.create') }}" class="btn-primary">+ Ajukan Permintaan</a>
</div>

<div class="card overflow-hidden p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-600">
            <tr>
                <th class="px-6 py-3 font-medium">Kategori</th>
                <th class="px-6 py-3 font-medium">Alasan</th>
                <th class="px-6 py-3 font-medium">Tanggal</th>
                <th class="px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Unduh</th>
                <th class="px-6 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($requests as $req)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $req->category->name }}</td>
                    <td class="px-6 py-4 max-w-xs truncate">{{ $req->reason }}</td>
                    <td class="px-6 py-4">{{ $req->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                            @if($req->status === 'approved') bg-green-100 text-green-700
                            @elseif($req->status === 'rejected') bg-red-100 text-red-700
                            @elseif($req->status === 'processing') bg-blue-100 text-blue-700
                            @else bg-yellow-100 text-yellow-700 @endif">
                            {{ $req->statusLabel() }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($req->letter?->hasStampedFile())
                            <a href="{{ route('letters.download.stamped', $req->letter) }}" class="text-green-600 hover:underline font-medium text-xs">Cap Basah</a>
                        @elseif($req->letter?->status === 'approved')
                            <span class="text-xs text-amber-600">Menunggu cap basah</span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('requests.show', $req) }}" class="text-indigo-600 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada permintaan surat.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($requests->hasPages())
        <div class="px-6 py-4 border-t">{{ $requests->links() }}</div>
    @endif
</div>
@endsection
