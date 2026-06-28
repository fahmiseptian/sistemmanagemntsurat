@extends('layouts.sms')

@section('title', 'Surat Masuk')

@section('content')
<x-form.page-header
    title="Surat Masuk"
    description="Lihat permintaan surat dari guru dan orang tua. Mode tampilan saja."
/>

<div class="card overflow-hidden p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-600">
            <tr>
                <th class="px-6 py-3 font-medium">Pemohon</th>
                <th class="px-6 py-3 font-medium">Kategori</th>
                <th class="px-6 py-3 font-medium">Alasan</th>
                <th class="px-6 py-3 font-medium">Tanggal</th>
                <th class="px-6 py-3 font-medium">Status</th>
                <th class="px-6 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($requests as $req)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $req->user->name }}</td>
                    <td class="px-6 py-4">{{ $req->category->name }}</td>
                    <td class="px-6 py-4 max-w-xs truncate text-gray-600">{{ $req->reason }}</td>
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
                        <a href="{{ route('kepsek.requests.show', $req) }}" class="text-[#2d337a] hover:underline font-medium">Lihat</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada surat masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($requests->hasPages())
        <div class="px-6 py-4 border-t">{{ $requests->links() }}</div>
    @endif
</div>
@endsection
