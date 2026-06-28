@extends('layouts.sms')

@section('title', 'Kategori Surat')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Kategori Surat</h1>
    <a href="{{ route('categories.create') }}" class="btn-primary">+ Tambah Kategori</a>
</div>

<div class="card overflow-hidden p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-600">
            <tr>
                <th class="px-6 py-3 font-medium">Nama Kategori</th>
                <th class="px-6 py-3 font-medium">Tipe Template</th>
                <th class="px-6 py-3 font-medium">Jumlah Surat</th>
                <th class="px-6 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($categories as $category)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $category->name }}</td>
                    <td class="px-6 py-4 capitalize">{{ $category->template_type === 'manual' ? 'Manual' : 'Import' }}</td>
                    <td class="px-6 py-4">{{ $category->letters_count }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('categories.edit', $category) }}" class="text-indigo-600 hover:underline">Edit</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($categories->hasPages())
        <div class="px-6 py-4 border-t">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
