@extends('layouts.sms')

@section('title', 'Tambah Pengguna')

@section('content')
<x-form.page-header
    title="Tambah Pengguna"
    description="Buat akun baru untuk Admin, Kepala Sekolah, Guru, atau Orang Tua."
    :back="route('users.index')"
    backLabel="Daftar Pengguna"
/>

@if($hasKepalaSekolah)
    <x-form.alert type="info">
        Peran Kepala Sekolah tidak tersedia karena sudah ada akun Kepala Sekolah terdaftar.
    </x-form.alert>
@endif

<x-form.card title="Data Akun" description="Lengkapi informasi pengguna baru di bawah ini.">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="form-section">
            <p class="form-section-title">Informasi Dasar</p>

            <x-form.group label="Nama lengkap" name="name" required>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="form-input @error('name') form-input-error @enderror"
                    placeholder="Contoh: Budi Santoso">
            </x-form.group>

            <x-form.group label="Email" name="email" hint="Email digunakan untuk login ke sistem." required>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="form-input @error('email') form-input-error @enderror"
                    placeholder="user@email.com">
            </x-form.group>

            <x-form.group label="Peran" name="role" required>
                <select name="role" required class="form-input @error('role') form-input-error @enderror">
                    <option value="">— Pilih peran —</option>
                    @foreach($roles as $value => $label)
                        @php $disabled = $value === 'kepala_sekolah' && $hasKepalaSekolah; @endphp
                        <option value="{{ $value }}" {{ old('role') === $value ? 'selected' : '' }} {{ $disabled ? 'disabled' : '' }}>
                            {{ $label }}{{ $disabled ? ' (sudah ada)' : '' }}
                        </option>
                    @endforeach
                </select>
            </x-form.group>
        </div>

        <div class="form-divider"></div>

        <div class="form-section">
            <p class="form-section-title">Keamanan</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form.group label="Password" name="password" required>
                    <input type="password" name="password" required
                        class="form-input @error('password') form-input-error @enderror"
                        placeholder="Minimal 8 karakter">
                </x-form.group>

                <x-form.group label="Konfirmasi password" name="password_confirmation" required>
                    <input type="password" name="password_confirmation" required
                        class="form-input"
                        placeholder="Ulangi password">
                </x-form.group>
            </div>
        </div>

        <x-form.actions :cancel-url="route('users.index')" submit-label="Simpan Akun" />
    </form>
</x-form.card>
@endsection
