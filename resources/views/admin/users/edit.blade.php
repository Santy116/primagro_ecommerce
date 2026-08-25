@extends('layouts.admin.app')

@section('title', 'Edit Pengguna - Admin Panel')
@section('page_title', 'Edit Pengguna')

@section('content')
    <x-admin.page-header
        title="Edit Pengguna"
        subtitle="Perbarui data akun pengguna."
        :back-href="route('admin.users.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali form pengguna.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.users.update', $user) }}"
        class="grid w-full grid-cols-1 items-start gap-5 xl:grid-cols-2"
    >
        @csrf
        @method('PUT')

        <x-admin.card title="Data Akun" class="h-full">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-admin.form.input
                    label="Nama"
                    name="name"
                    :value="$user->name"
                    placeholder="Nama lengkap"
                    required
                />

                <x-admin.form.input
                    label="Email"
                    name="email"
                    type="email"
                    :value="$user->email"
                    placeholder="nama@email.com"
                    required
                />

                <div>
                    <x-admin.form.input
                        label="Password Baru"
                        name="password"
                        type="password"
                        placeholder="Kosongkan jika tidak diganti"
                    />

                    <p class="mt-1.5 text-xs font-semibold text-[#7b8c61]">
                        Minimal 8 karakter jika ingin mengganti password.
                    </p>
                </div>

                <div>
                    <x-admin.form.input
                        label="Konfirmasi Password"
                        name="password_confirmation"
                        type="password"
                        placeholder="Ulangi password baru"
                    />

                    <p class="mt-1.5 text-xs font-semibold text-[#7b8c61]">
                        Harus sama dengan password baru.
                    </p>
                </div>

                <x-admin.form.select label="Role" name="role" required>
                    <option value="pelanggan" {{ old('role', $user->role) === 'pelanggan' ? 'selected' : '' }}>
                        Pelanggan
                    </option>

                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="pemilik" {{ old('role', $user->role) === 'pemilik' ? 'selected' : '' }}>
                        Pemilik
                    </option>
                </x-admin.form.select>

                <x-admin.form.select label="Status" name="status" required>
                    <option value="aktif" {{ old('status', $user->status) === 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif" {{ old('status', $user->status) === 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </x-admin.form.select>
            </div>
        </x-admin.card>

        <x-admin.card title="Kontak & Alamat" class="h-full">
            <div class="grid grid-cols-1 gap-4">
                <x-admin.form.input
                    label="Nomor Telepon"
                    name="phone"
                    :value="$user->phone"
                    placeholder="Opsional"
                />

                <x-admin.form.textarea
                    label="Alamat"
                    name="address"
                    :value="$user->address"
                    rows="5"
                    placeholder="Opsional"
                />
            </div>

            <div class="mt-5 flex justify-end gap-3">
                <x-admin.button.secondary :href="route('admin.users.index')">
                    Batal
                </x-admin.button.secondary>

                <x-admin.button.primary type="submit">
                    Simpan Perubahan
                </x-admin.button.primary>
            </div>
        </x-admin.card>
    </form>
@endsection