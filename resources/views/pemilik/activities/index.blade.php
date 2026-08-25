@extends('layouts.pemilik.app')

@section('title', 'Monitoring Aktivitas - Pemilik')
@section('page_title', 'Monitoring Aktivitas')

@section('content')
    @php
        $activityLabels = [
            'login' => 'Login',
            'logout' => 'Logout',

            'tambah_produk' => 'Tambah Produk',
            'ubah_produk' => 'Ubah Produk',
            'hapus_produk' => 'Hapus Produk',
            'nonaktifkan_produk' => 'Nonaktifkan Produk',

            'tambah_kategori' => 'Tambah Kategori',
            'ubah_kategori' => 'Ubah Kategori',
            'hapus_kategori' => 'Hapus Kategori',
            'nonaktifkan_kategori' => 'Nonaktifkan Kategori',

            'ubah_stok' => 'Ubah Stok',
            'ubah_stok_minimum' => 'Ubah Stok Minimum',
            'stok_pesanan_keluar' => 'Stok Pesanan Keluar',
            'stok_pesanan_dikembalikan' => 'Pengembalian Stok',

            'ubah_status_pesanan' => 'Ubah Status Pesanan',
            'ubah_catatan_pesanan' => 'Ubah Catatan Pesanan',
            'ubah_pembayaran' => 'Ubah Pembayaran',
            'buat_transaksi' => 'Buat Transaksi',
            'ubah_transaksi' => 'Ubah Transaksi',

            'tambah_pengguna' => 'Tambah Pengguna',
            'ubah_pengguna' => 'Ubah Pengguna',
            'nonaktifkan_pengguna' => 'Nonaktifkan Pengguna',
            'hapus_pengguna' => 'Hapus Pengguna',

            'tambah_artikel' => 'Tambah Artikel',
            'ubah_artikel' => 'Ubah Artikel',
            'hapus_artikel' => 'Hapus Artikel',

            'tambah_galeri' => 'Tambah Galeri',
            'ubah_galeri' => 'Ubah Galeri',
            'hapus_galeri' => 'Hapus Galeri',
        ];

        $tableLabels = [
            'users' => 'Pengguna',
            'products' => 'Produk',
            'categories' => 'Kategori',
            'stocks' => 'Stok',
            'stock_movements' => 'Pergerakan Stok',
            'orders' => 'Pesanan',
            'payments' => 'Pembayaran',
            'transactions' => 'Transaksi',
            'articles' => 'Artikel',
            'galleries' => 'Galeri',
        ];

        $roleLabels = [
            'admin' => 'Admin',
            'pemilik' => 'Pemilik',
            'pelanggan' => 'Pelanggan',
        ];

        $criticalActivities = [
            'ubah_stok',
            'ubah_stok_minimum',
            'stok_pesanan_keluar',
            'stok_pesanan_dikembalikan',
            'ubah_status_pesanan',
            'ubah_pembayaran',
            'buat_transaksi',
            'ubah_transaksi',
            'nonaktifkan_pengguna',
            'hapus_pengguna',
        ];
    @endphp

    <div class="space-y-5">
        <div class="flex flex-col justify-between gap-3 lg:flex-row lg:items-end">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-[#173c2a]">
                    Monitoring Aktivitas
                </h1>

                <p class="mt-1 text-sm font-medium text-[#748264]">
                    Riwayat aktivitas dan perubahan data pada sistem.
                </p>
            </div>

            <div class="text-sm font-semibold text-[#748264]">
                {{ now()->format('d M Y') }}
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-2xl border border-[#dce6ce] bg-white px-4 py-4 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#839173]">
                    Total Aktivitas
                </p>

                <p class="mt-1.5 text-2xl font-extrabold text-[#173c2a]">
                    {{ number_format($summary['total']) }}
                </p>
            </div>

            <div class="rounded-2xl border border-[#dce6ce] bg-white px-4 py-4 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#839173]">
                    Hari Ini
                </p>

                <p class="mt-1.5 text-2xl font-extrabold text-[#173c2a]">
                    {{ number_format($summary['today']) }}
                </p>
            </div>

            <div class="rounded-2xl border border-[#eadfb8] bg-[#fffdf6] px-4 py-4 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#927721]">
                    Aktivitas Kritis
                </p>

                <p class="mt-1.5 text-2xl font-extrabold text-[#8a6914]">
                    {{ number_format($summary['critical']) }}
                </p>
            </div>

            <div class="rounded-2xl border border-[#dce6ce] bg-white px-4 py-4 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#839173]">
                    Pelaku
                </p>

                <p class="mt-1.5 text-2xl font-extrabold text-[#173c2a]">
                    {{ number_format($summary['actors']) }}
                </p>
            </div>
        </div>

        <section class="overflow-hidden rounded-[1.35rem] border border-[#dbe5cd] bg-white shadow-sm">
            <div class="border-b border-[#e4ead7] px-5 py-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-[#173c2a]">
                            Filter Aktivitas
                        </h2>

                        <p class="mt-0.5 text-xs font-medium text-[#7b8c61]">
                            Temukan aktivitas berdasarkan pelaku, jenis, data, atau periode.
                        </p>
                    </div>

                    @if (request()->hasAny([
                        'search',
                        'role',
                        'activity',
                        'table',
                        'scope',
                        'date_from',
                        'date_to',
                    ]))
                        <a
                            href="{{ route('pemilik.activities.index') }}"
                            class="text-xs font-bold text-[#6f8f2a] hover:text-[#173c2a]"
                        >
                            Reset Filter
                        </a>
                    @endif
                </div>
            </div>

            <form
                method="GET"
                action="{{ route('pemilik.activities.index') }}"
                class="px-5 py-4"
            >
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">
                    <div class="xl:col-span-2">
                        <label
                            for="search"
                            class="mb-1.5 block text-xs font-bold text-[#35573f]"
                        >
                            Pencarian
                        </label>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Pelaku, email, aktivitas, atau record..."
                            class="h-10 w-full rounded-xl border border-[#cedbbd] bg-white px-3 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                        >
                    </div>

                    <div>
                        <label
                            for="scope"
                            class="mb-1.5 block text-xs font-bold text-[#35573f]"
                        >
                            Lingkup
                        </label>

                        <select
                            id="scope"
                            name="scope"
                            class="h-10 w-full rounded-xl border border-[#cedbbd] bg-white px-3 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                        >
                            <option value="all" {{ request('scope', 'all') === 'all' ? 'selected' : '' }}>
                                Semua Aktivitas
                            </option>

                            <option value="critical" {{ request('scope') === 'critical' ? 'selected' : '' }}>
                                Aktivitas Kritis
                            </option>
                        </select>
                    </div>

                    <div>
                        <label
                            for="role"
                            class="mb-1.5 block text-xs font-bold text-[#35573f]"
                        >
                            Role
                        </label>

                        <select
                            id="role"
                            name="role"
                            class="h-10 w-full rounded-xl border border-[#cedbbd] bg-white px-3 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                        >
                            <option value="">
                                Semua Role
                            </option>

                            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                            <option value="pemilik" {{ request('role') === 'pemilik' ? 'selected' : '' }}>
                                Pemilik
                            </option>

                            <option value="pelanggan" {{ request('role') === 'pelanggan' ? 'selected' : '' }}>
                                Pelanggan
                            </option>

                            <option value="system" {{ request('role') === 'system' ? 'selected' : '' }}>
                                Sistem
                            </option>
                        </select>
                    </div>

                    <div>
                        <label
                            for="activity"
                            class="mb-1.5 block text-xs font-bold text-[#35573f]"
                        >
                            Aktivitas
                        </label>

                        <select
                            id="activity"
                            name="activity"
                            class="h-10 w-full rounded-xl border border-[#cedbbd] bg-white px-3 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                        >
                            <option value="">
                                Semua Aktivitas
                            </option>

                            @foreach ($activityOptions as $activityOption)
                                <option
                                    value="{{ $activityOption }}"
                                    {{ request('activity') === $activityOption ? 'selected' : '' }}
                                >
                                    {{ $activityLabels[$activityOption] ?? ucwords(str_replace('_', ' ', $activityOption)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label
                            for="table"
                            class="mb-1.5 block text-xs font-bold text-[#35573f]"
                        >
                            Data
                        </label>

                        <select
                            id="table"
                            name="table"
                            class="h-10 w-full rounded-xl border border-[#cedbbd] bg-white px-3 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                        >
                            <option value="">
                                Semua Data
                            </option>

                            @foreach ($tableOptions as $tableOption)
                                <option
                                    value="{{ $tableOption }}"
                                    {{ request('table') === $tableOption ? 'selected' : '' }}
                                >
                                    {{ $tableLabels[$tableOption] ?? ucwords(str_replace('_', ' ', $tableOption)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label
                            for="date_from"
                            class="mb-1.5 block text-xs font-bold text-[#35573f]"
                        >
                            Dari Tanggal
                        </label>

                        <input
                            type="date"
                            id="date_from"
                            name="date_from"
                            value="{{ request('date_from') }}"
                            class="h-10 w-full rounded-xl border border-[#cedbbd] bg-white px-3 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                        >
                    </div>

                    <div>
                        <label
                            for="date_to"
                            class="mb-1.5 block text-xs font-bold text-[#35573f]"
                        >
                            Sampai Tanggal
                        </label>

                        <input
                            type="date"
                            id="date_to"
                            name="date_to"
                            value="{{ request('date_to') }}"
                            class="h-10 w-full rounded-xl border border-[#cedbbd] bg-white px-3 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                        >
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex h-10 items-center justify-center rounded-xl bg-[#173c2a] px-5 text-sm font-bold text-white transition hover:bg-[#244f39]"
                    >
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-[1.35rem] border border-[#dbe5cd] bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e4ead7] px-5 py-4">
                <div>
                    <h2 class="text-sm font-extrabold text-[#173c2a]">
                        Riwayat Aktivitas
                    </h2>

                    <p class="mt-0.5 text-xs font-medium text-[#7b8c61]">
                        {{ number_format($activities->total()) }} aktivitas ditemukan
                    </p>
                </div>

                <span class="rounded-full bg-[#f1f5ea] px-3 py-1 text-xs font-bold text-[#5d6f50]">
                    Read Only
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] border-collapse">
                    <thead>
                        <tr class="border-b border-[#e4ead7] bg-[#f6f9f1]">
                            <th class="w-[155px] px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#718064]">
                                Waktu
                            </th>

                            <th class="w-[210px] px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#718064]">
                                Pelaku
                            </th>

                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#718064]">
                                Aktivitas
                            </th>

                            <th class="w-[150px] px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#718064]">
                                Data
                            </th>

                            <th class="w-[130px] px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#718064]">
                                IP Address
                            </th>

                            <th class="w-[80px] px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wider text-[#718064]">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#edf0e8]">
                        @forelse ($activities as $activity)
                            @php
                                $isCritical = in_array(
                                    $activity->activity,
                                    $criticalActivities,
                                    true
                                );
                            @endphp

                            <tr class="transition hover:bg-[#fafcf7]">
                                <td class="px-4 py-3 align-top">
                                    <p class="whitespace-nowrap text-xs font-bold text-[#173c2a]">
                                        {{ $activity->created_at->format('d M Y') }}
                                    </p>

                                    <p class="mt-0.5 text-[11px] font-semibold text-[#7b8c61]">
                                        {{ $activity->created_at->format('H:i:s') }}
                                    </p>
                                </td>

                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-start gap-2.5">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#eaf1dc] text-xs font-extrabold text-[#66852b]">
                                            {{ strtoupper(substr($activity->user?->name ?? 'S', 0, 1)) }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="max-w-[160px] truncate text-xs font-bold text-[#173c2a]">
                                                {{ $activity->user?->name ?? 'Sistem' }}
                                            </p>

                                            <div class="mt-1">
                                                <span class="rounded-full bg-[#f1f4ed] px-2 py-0.5 text-[10px] font-bold text-[#66735b]">
                                                    {{ $activity->role
                                                        ? ($roleLabels[$activity->role] ?? ucfirst($activity->role))
                                                        : 'Sistem' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-center gap-2">
                                        <p class="text-xs font-bold text-[#173c2a]">
                                            {{ $activityLabels[$activity->activity]
                                                ?? ucwords(str_replace('_', ' ', $activity->activity)) }}
                                        </p>

                                        @if ($isCritical)
                                            <span class="rounded-full bg-[#fff8e6] px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide text-[#9a6b13]">
                                                Kritis
                                            </span>
                                        @endif
                                    </div>

                                    @if ($activity->description)
                                        <p class="mt-1 max-w-[420px] text-[11px] font-medium leading-4 text-[#7b8c61]">
                                            {{ \Illuminate\Support\Str::limit($activity->description, 115) }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-4 py-3 align-top">
                                    @if ($activity->table_name)
                                        <p class="text-xs font-bold text-[#173c2a]">
                                            {{ $tableLabels[$activity->table_name]
                                                ?? ucwords(str_replace('_', ' ', $activity->table_name)) }}
                                        </p>

                                        <p class="mt-0.5 text-[11px] font-semibold text-[#7b8c61]">
                                            ID #{{ $activity->record_id ?? '-' }}
                                        </p>
                                    @else
                                        <span class="text-xs font-medium text-[#9aa38f]">
                                            -
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 align-top">
                                    <span class="font-mono text-[11px] font-semibold text-[#5d6f50]">
                                        {{ $activity->ip_address ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center align-middle">
                                    <a
                                        href="{{ route('pemilik.activities.show', $activity) }}"
                                        title="Detail Aktivitas"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#d7e1c8] bg-white text-[#173c2a] transition hover:border-[#8fb339] hover:bg-[#edf4df]"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-4 w-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.9"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M2.75 12s3.5-6 9.25-6 9.25 6 9.25 6-3.5 6-9.25 6S2.75 12 2.75 12Z"
                                            />

                                            <circle
                                                cx="12"
                                                cy="12"
                                                r="2.5"
                                            />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="6"
                                    class="px-5 py-12 text-center"
                                >
                                    <p class="text-sm font-bold text-[#173c2a]">
                                        Aktivitas tidak ditemukan
                                    </p>

                                    <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                                        Ubah filter untuk melihat data lainnya.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($activities->hasPages())
                <div class="border-t border-[#e4ead7] px-5 py-4">
                    {{ $activities->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection