@extends('layouts.sms')

@section('title', 'Persetujuan Surat')

@section('content')
<x-form.page-header
    title="Persetujuan Surat"
    description="Kelola persetujuan surat yang menunggu tanda tangan kepala sekolah."
/>

<x-form.card title="Tanda Tangan Digital" description="Unggah gambar tanda tangan untuk dicetak pada surat yang disetujui." class="mb-6">
    <form action="{{ route('profile.signature') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-section">
            @if(auth()->user()->signature_path)
                <div class="p-5 bg-green-50 border border-green-100 rounded-xl mb-2">
                    <div class="flex items-start gap-4">
                        <div class="shrink-0 w-40 h-28 bg-white border border-green-200 rounded-lg flex items-center justify-center p-3">
                            <img src="{{ asset('storage/'.auth()->user()->signature_path) }}"
                                alt="Tanda Tangan Digital"
                                class="max-w-full max-h-full object-contain">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-green-800">Tanda tangan digital aktif</p>
                            <p class="text-xs text-green-700 mt-1 leading-relaxed">
                                Tanda tangan Anda sudah terunggah dan akan otomatis ditempatkan pada surat yang Anda setujui.
                            </p>
                            <p class="text-xs text-green-600 mt-2">Unggah file baru di bawah untuk mengganti tanda tangan.</p>
                        </div>
                    </div>
                </div>
            @endif

            <x-form.group
                label="File tanda tangan"
                name="signature"
                hint="Format gambar: PNG atau JPG. Latar belakang transparan disarankan."
                :required="!auth()->user()->signature_path"
            >
                <div class="form-file-zone max-w-md">
                    <input type="file" name="signature" accept="image/*" id="signatureFile" {{ auth()->user()->signature_path ? '' : 'required' }}>
                    <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    <p class="text-sm font-medium text-gray-700">{{ auth()->user()->signature_path ? 'Klik untuk ganti tanda tangan' : 'Klik untuk unggah tanda tangan' }}</p>
                    <p id="signatureFileName" class="text-xs text-[#2d337a] font-medium mt-2 hidden"></p>
                </div>
            </x-form.group>
        </div>

        <x-form.actions :submit-label="auth()->user()->signature_path ? 'Ganti Tanda Tangan' : 'Simpan Tanda Tangan'" />
    </form>
</x-form.card>

<div class="card overflow-hidden p-0">
    <div class="px-6 py-4 border-b bg-gray-50 font-semibold">Surat Menunggu Persetujuan</div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-600">
            <tr>
                <th class="px-6 py-3 font-medium">No. Surat</th>
                <th class="px-6 py-3 font-medium">Judul</th>
                <th class="px-6 py-3 font-medium">Kategori</th>
                <th class="px-6 py-3 font-medium">Dibuat oleh</th>
                <th class="px-6 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($letters as $letter)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $letter->letter_number }}</td>
                    <td class="px-6 py-4">{{ $letter->displayTitle() }}</td>
                    <td class="px-6 py-4">{{ $letter->category->name }}</td>
                    <td class="px-6 py-4">{{ $letter->user->name }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('approvals.show', $letter) }}" class="text-indigo-600 hover:underline">Detail & Setujui</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Tidak ada surat menunggu persetujuan.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($letters->hasPages())
        <div class="px-6 py-4 border-t">{{ $letters->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('signatureFile')?.addEventListener('change', function() {
    const el = document.getElementById('signatureFileName');
    if (this.files[0]) {
        el.textContent = this.files[0].name;
        el.classList.remove('hidden');
    } else {
        el.classList.add('hidden');
    }
});
</script>
@endpush
