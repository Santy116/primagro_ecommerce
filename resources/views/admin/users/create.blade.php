@extends('layouts.admin.app')

@section('title', 'Tambah Pengguna - Admin Panel')
@section('page_title', 'Tambah Pengguna')

@section('content')
    <x-admin.page-header
        title="Tambah Pengguna"
        subtitle="Tambahkan akun pelanggan, admin, atau pemilik."
        :back-href="route('admin.users.index')"
    />

    @if ($errors->any())
        <x-admin.alert type="error">
            Data belum valid. Periksa kembali form pengguna.
        </x-admin.alert>
    @endif

    <form
        method="POST"
        action="{{ route('admin.users.store') }}"
        class="grid w-full grid-cols-1 items-start gap-5 xl:grid-cols-2"
    >
        @csrf

        <x-admin.card title="Data Akun" class="h-full">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-admin.form.input
                    label="Nama"
                    name="name"
                    placeholder="Nama lengkap"
                    required
                />

                <x-admin.form.input
                    label="Email"
                    name="email"
                    type="email"
                    placeholder="nama@email.com"
                    required
                />

                <div>
                    <x-admin.form.input
                        label="Password"
                        name="password"
                        type="password"
                        placeholder="Minimal 8 karakter"
                        required
                    />

                    <p class="mt-1.5 text-xs font-semibold text-[#7b8c61]">
                        Password wajib minimal 8 karakter.
                    </p>
                </div>

                <div>
                    <x-admin.form.input
                        label="Konfirmasi Password"
                        name="password_confirmation"
                        type="password"
                        placeholder="Ulangi password"
                        required
                    />

                    <p class="mt-1.5 text-xs font-semibold text-[#7b8c61]">
                        Harus sama dengan password.
                    </p>
                </div>

                <x-admin.form.select label="Role" name="role" required>
                    <option value="pelanggan" {{ old('role', 'pelanggan') === 'pelanggan' ? 'selected' : '' }}>
                        Pelanggan
                    </option>

                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="pemilik" {{ old('role') === 'pemilik' ? 'selected' : '' }}>
                        Pemilik
                    </option>
                </x-admin.form.select>

                <x-admin.form.select label="Status" name="status" required>
                    <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>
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
                    placeholder="Opsional"
                />

                <x-admin.form.textarea
                    label="Alamat"
                    name="address"
                    rows="5"
                    placeholder="Opsional"
                />
            </div>

            <div class="mt-5 flex justify-end gap-3">
                <x-admin.button.secondary :href="route('admin.users.index')">
                    Batal
                </x-admin.button.secondary>

                <x-admin.button.primary type="submit">
                    Simpan Pengguna
                </x-admin.button.primary>
            </div>
        </x-admin.card>
    </form>
@endsection