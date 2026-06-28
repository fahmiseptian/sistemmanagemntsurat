@extends('layouts.sms')

@section('title', 'Edit Surat')

@section('content')
<x-form.page-header
    title="Edit Surat"
    :description="$letter->letter_number . ' — ' . $letter->displayTitle()"
    :back="route('letters.index')"
    backLabel="Daftar Surat"
/>

<x-form.card title="Isi Surat">
    <form action="{{ route('letters.update', $letter) }}" method="POST">
        @csrf @method('PUT')
        <input type="hidden" name="status" value="pending_approval">

        <div class="form-section">
            <div class="max-w-xs">
                <x-form.group label="Tanggal surat" name="letter_date" required>
                    <input type="date" name="letter_date"
                        value="{{ old('letter_date', $letter->letter_date->format('Y-m-d')) }}" required
                        class="form-input @error('letter_date') form-input-error @enderror">
                </x-form.group>
            </div>

            <x-form.group label="Isi surat" name="content" required>
                <textarea id="summernote" name="content">{{ old('content', $letter->content) }}</textarea>
            </x-form.group>
        </div>

        <x-form.actions :cancel-url="route('letters.index')" submit-label="Simpan Perubahan" />
    </form>
</x-form.card>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#summernote').summernote({
        height: 500,
        fontNames: ['Arial', 'Times New Roman', 'Courier New'],
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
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
