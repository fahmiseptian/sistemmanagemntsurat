@extends('layouts.sms')

@section('title', 'Buat Surat — Langkah 2')

@section('content')
<x-form.page-header
    title="Buat Surat"
    description="Langkah 2 — Atur tanggal dan tulis isi surat."
    :back="route('letters.create')"
    backLabel="Kembali ke Langkah 1"
/>

<x-form.card title="Isi Surat" max-width="full">
    <form action="{{ route('letters.store') }}" method="POST">
        @csrf
        <div class="form-section">
            <div class="max-w-xs">
                <x-form.group label="Tanggal surat" name="letter_date" required>
                    <input type="date" name="letter_date"
                        value="{{ old('letter_date', now()->format('Y-m-d')) }}" required
                        class="form-input @error('letter_date') form-input-error @enderror">
                </x-form.group>
            </div>

            <x-form.group label="Isi surat" name="content" required>
                <textarea id="summernote" name="content">{{ old('content', $content) }}</textarea>
            </x-form.group>
        </div>

        <x-form.actions :cancel-url="route('letters.create')" cancel-label="Kembali" submit-label="Simpan Surat" />
    </form>
</x-form.card>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#summernote').summernote({
        height: 500,
        fontNames: ['Arial', 'Arial Black', 'Times New Roman', 'Courier New'],
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen', 'codeview']]
        ]
    });
});
</script>
@endpush
