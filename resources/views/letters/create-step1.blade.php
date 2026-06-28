@extends('layouts.sms')

@section('title', 'Buat Surat')

@section('content')
<x-form.page-header
    title="Buat Surat"
    description="Langkah 1 — Pilih kategori dan isi data awal surat."
    :back="route('letters.index')"
    backLabel="Daftar Surat"
/>

<x-form.card title="Data Surat" max-width="2xl" class="mx-auto">
    <form action="{{ route('letters.store.step1') }}" method="POST">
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

            <x-form.group label="Nomor surat" name="letter_number" required>
                <input type="text" name="letter_number"
                    value="{{ old('letter_number', '422.1/018/UPT SDN.P1/IV /'.date('Y')) }}" required
                    class="form-input @error('letter_number') form-input-error @enderror">
            </x-form.group>

            <x-form.group label="Judul ringkas" name="title" optional hint="Kosongkan untuk memakai nama kategori di daftar surat.">
                <input type="text" name="title" value="{{ old('title') }}"
                    class="form-input @error('title') form-input-error @enderror"
                    placeholder="Kosongkan untuk memakai nama kategori">
            </x-form.group>
        </div>

        <x-form.actions :cancel-url="route('letters.index')" cancel-label="Batal" submit-label="Lanjut ke Editor Surat" />
    </form>
</x-form.card>

<div class="max-w-2xl mx-auto mt-4">
    <x-form.alert type="info">
        Langkah berikutnya membuka editor isi surat berdasarkan template HTML kategori yang dipilih.
    </x-form.alert>
</div>
@endsection
