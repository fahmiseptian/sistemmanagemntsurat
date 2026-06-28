@extends('layouts.sms')

@section('title', 'Edit Pengguna')

@section('content')
<x-form.page-header
    title="Edit Pengguna"
    :description="'Perbarui data akun ' . $user->name"
    :back="route('users.index')"
    backLabel="Daftar Pengguna"
/>

<x-form.card title="Data Akun" :description="$user->roleLabel() . ' · ' . $user->email">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-section">
            <p class="form-section-title">Informasi Dasar</p>

            <x-form.group label="Nama lengkap" name="name" required>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="form-input @error('name') form-input-error @enderror">
            </x-form.group>

            <x-form.group label="Email" name="email" required>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="form-input @error('email') form-input-error @enderror">
            </x-form.group>

            <x-form.group
                label="Peran"
                name="role"
                :hint="$user->isKepalaSekolah() ? 'Akun ini adalah Kepala Sekolah aktif. Ubah peran hanya jika akan digantikan.' : null"
                required
            >
                <select name="role" required class="form-input @error('role') form-input-error @enderror">
                    @foreach($roles as $value => $label)
                        @php $disabled = $value === 'kepala_sekolah' && $hasKepalaSekolah && ! $user->isKepalaSekolah(); @endphp
                        <option value="{{ $value }}" {{ old('role', $user->role) === $value ? 'selected' : '' }} {{ $disabled ? 'disabled' : '' }}>
                            {{ $label }}{{ $disabled ? ' (sudah ada)' : '' }}
                        </option>
                    @endforeach
                </select>
            </x-form.group>
        </div>

        <div class="form-divider"></div>

        <div class="form-section">
            <p class="form-section-title">Ubah Password</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-form.group label="Password baru" name="password" hint="Kosongkan jika tidak ingin mengubah password.">
                    <input type="password" name="password"
                        class="form-input @error('password') form-input-error @enderror"
                        placeholder="Password baru">
                </x-form.group>

                <x-form.group label="Konfirmasi password baru" name="password_confirmation">
                    <input type="password" name="password_confirmation"
                        class="form-input"
                        placeholder="Ulangi password baru">
                </x-form.group>
            </div>
        </div>

        <x-form.actions :cancel-url="route('users.index')" submit-label="Simpan Perubahan" />
    </form>
</x-form.card>
@endsection
