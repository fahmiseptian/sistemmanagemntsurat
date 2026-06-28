@extends('layouts.sms')

@section('title', 'Ajukan Permintaan Surat')

@section('content')
<x-form.page-header
    title="Ajukan Permintaan Surat"
    description="Pilih kategori surat dan jelaskan alasan pembuatan surat."
    :back="route('requests.index')"
    backLabel="Riwayat Permintaan"
/>

<x-form.card title="Formulir Permintaan" description="Permintaan akan diproses oleh Admin/TU sekolah.">
    <form action="{{ route('requests.store') }}" method="POST">
        @csrf
        <div class="form-section">
            <x-form.group label="Kategori surat" name="letter_category_id" required>
                <select name="letter_category_id" required
                    class="form-input @error('letter_category_id') form-input-error @enderror">
                    <option value="">— Pilih kategori —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('letter_category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </x-form.group>

            <x-form.group label="Sebab pembuatan surat" name="reason" hint="Jelaskan secara singkat mengapa surat ini dibutuhkan." required>
                <textarea name="reason" rows="5" required
                    class="form-input @error('reason') form-input-error @enderror"
                    placeholder="Contoh: Diperlukan untuk proses pindah sekolah anak ke SDN lain...">{{ old('reason') }}</textarea>
            </x-form.group>
        </div>

        <x-form.actions :cancel-url="route('requests.index')" submit-label="Kirim Permintaan" />
    </form>
</x-form.card>
@endsection
