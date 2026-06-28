@extends('layouts.sms')

@section('title', 'Tambah Kategori Surat')

@section('content')
<x-form.page-header
    title="Tambah Kategori Surat"
    description="Buat kategori surat baru beserta template HTML-nya."
    :back="route('categories.index')"
    backLabel="Daftar Kategori"
/>

<x-form.card title="Detail Kategori" max-width="3xl">
    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data" id="categoryForm">
        @csrf
        <div class="form-section">
            <x-form.group label="Nama kategori surat" name="name" required>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="form-input @error('name') form-input-error @enderror"
                    placeholder="Contoh: Surat Keterangan Sekolah">
            </x-form.group>

            <div>
                <label class="form-label">Cara membuat template surat</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-1">
                    <label class="form-radio-card">
                        <input type="radio" name="template_type" value="manual" checked onchange="toggleTemplateType()">
                        <div>
                            <span class="block text-sm font-semibold text-gray-900">Buat Manual</span>
                            <span class="block text-xs text-gray-500 mt-0.5">Tulis template langsung di editor</span>
                        </div>
                    </label>
                    <label class="form-radio-card">
                        <input type="radio" name="template_type" value="import" onchange="toggleTemplateType()">
                        <div>
                            <span class="block text-sm font-semibold text-gray-900">Import Dokumen</span>
                            <span class="block text-xs text-gray-500 mt-0.5">Unggah file HTML, TXT, atau Word</span>
                        </div>
                    </label>
                </div>
            </div>

            <div id="importSection" class="hidden">
                <label class="form-label">File dokumen</label>
                <div class="form-file-zone">
                    <input type="file" name="import_file" accept=".html,.htm,.txt,.doc,.docx" id="importFile">
                    <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-sm font-medium text-gray-700">Klik atau seret file ke sini</p>
                    <p class="text-xs text-gray-500 mt-1">HTML, TXT, DOC, DOCX — maks. 5 MB</p>
                    <p id="fileName" class="text-xs text-[#2d337a] font-medium mt-2 hidden"></p>
                </div>
            </div>

            <div id="manualSection">
                <x-form.group label="Template surat" name="template_html">
                    <textarea id="summernote" name="template_html">{{ old('template_html') }}</textarea>
                </x-form.group>
            </div>
        </div>

        <x-form.actions :cancel-url="route('categories.index')" submit-label="Simpan Kategori" />
    </form>
</x-form.card>
@endsection

@push('scripts')
<script>
function toggleTemplateType() {
    const isImport = document.querySelector('input[name="template_type"]:checked').value === 'import';
    document.getElementById('importSection').classList.toggle('hidden', !isImport);
    document.getElementById('manualSection').classList.toggle('hidden', isImport);
}
document.getElementById('importFile')?.addEventListener('change', function() {
    const el = document.getElementById('fileName');
    if (this.files[0]) {
        el.textContent = this.files[0].name;
        el.classList.remove('hidden');
    } else {
        el.classList.add('hidden');
    }
});
$(document).ready(function() {
    $('#summernote').summernote({
        height: 400,
        fontNames: ['Arial', 'Times New Roman'],
        toolbar: [
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['view', ['fullscreen', 'codeview']]
        ]
    });
});
</script>
@endpush
