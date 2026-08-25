@extends('layouts.pemilik.app')

@section('title', 'Detail Log Aktivitas - Pemilik')
@section('page_title', 'Detail Log Aktivitas')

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

        $fieldLabels = [
            'name' => 'Nama',
            'email' => 'Email',
            'phone' => 'Nomor Telepon',
            'address' => 'Alamat',
            'role' => 'Role',
            'status' => 'Status',
            'title' => 'Judul',
            'slug' => 'Slug',
            'content' => 'Konten',
            'description' => 'Deskripsi',
            'image' => 'Gambar',
            'category_id' => 'Kategori',
            'code' => 'Kode',
            'price' => 'Harga',
            'size' => 'Ukuran',
            'unit' => 'Satuan',
            'main_image' => 'Gambar Utama',
            'quantity' => 'Jumlah',
            'minimum_stock' => 'Stok Minimum',
            'difference' => 'Selisih',
            'type' => 'Tipe',
            'note' => 'Catatan',
            'movement_date' => 'Tanggal Pergerakan',
            'order_number' => 'Nomor Pesanan',
            'payment_code' => 'Kode Pembayaran',
            'payment_method' => 'Metode Pembayaran',
            'payment_gateway' => 'Payment Gateway',
            'amount' => 'Nominal',
            'gateway_reference' => 'Referensi Pembayaran',
            'paid_at' => 'Dibayar Pada',
            'transaction_number' => 'Nomor Transaksi',
            'transaction_date' => 'Tanggal Transaksi',
            'total_amount' => 'Total',
            'published_at' => 'Tanggal Publikasi',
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

        $oldValues = $activityLog->old_values ?? [];
        $newValues = $activityLog->new_values ?? [];

        $fields = collect(array_keys($oldValues))
            ->merge(array_keys($newValues))
            ->unique()
            ->values();

        $isCritical = in_array($activityLog->activity, $criticalActivities, true);

        $formatValue = function ($value) {
            if ($value === null || $value === '') {
                return '-';
            }

            if (is_bool($value)) {
                return $value ? 'Ya' : 'Tidak';
            }

            if (is_array($value)) {
                return json_encode(
                    $value,
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                );
            }

            return (string) $value;
        };
    @endphp

    <div class="space-y-5">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <a
                    href="{{ route('pemilik.activities.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                    </svg>

                    Kembali
                </a>

                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#173c2a]">
                    Detail Log Aktivitas
                </h1>

                <p class="mt-1 text-sm font-medium text-[#748264]">
                    Log #{{ $activityLog->id }}
                </p>
            </div>

            <div class="flex gap-2">
                @if ($isCritical)
                    <span class="rounded-full bg-[#fff8e6] px-3 py-1.5 text-xs font-bold text-[#9a6b13]">
                        Aktivitas Kritis
                    </span>
                @endif

                <span class="rounded-full bg-[#eef3e8] px-3 py-1.5 text-xs font-bold text-[#5d6f50]">
                    Read Only
                </span>
            </div>
        </div>

        <section class="overflow-hidden rounded-[1.35rem] border border-[#dbe5cd] bg-white shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.6fr)_minmax(300px,0.4fr)]">
                <div class="p-5 lg:border-r lg:border-[#e4ead7]">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#7b8c61]">
                                Aktivitas
                            </p>

                            <h2 class="mt-1 text-lg font-extrabold text-[#173c2a]">
                                {{ $activityLabels[$activityLog->activity]
                                    ?? ucwords(str_replace('_', ' ', $activityLog->activity)) }}
                            </h2>

                            @if ($activityLog->description)
                                <p class="mt-2 max-w-3xl text-sm font-medium leading-6 text-[#66735b]">
                                    {{ $activityLog->description }}
                                </p>
                            @endif
                        </div>

                        <div class="shrink-0 sm:text-right">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#7b8c61]">
                                Waktu
                            </p>

                            <p class="mt-1 text-sm font-bold text-[#173c2a]">
                                {{ $activityLog->created_at->format('d M Y') }}
                            </p>

                            <p class="mt-0.5 text-xs font-semibold text-[#7b8c61]">
                                {{ $activityLog->created_at->format('H:i:s') }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 border-t border-[#edf0e8] pt-4 sm:grid-cols-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#7b8c61]">
                                Pelaku
                            </p>

                            <p class="mt-1 text-sm font-bold text-[#173c2a]">
                                {{ $activityLog->user?->name ?? 'Sistem' }}
                            </p>

                            <p class="mt-0.5 truncate text-xs font-semibold text-[#7b8c61]">
                                {{ $activityLog->user?->email ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#7b8c61]">
                                Role
                            </p>

                            <p class="mt-1 text-sm font-bold text-[#173c2a]">
                                {{ $activityLog->role
                                    ? ($roleLabels[$activityLog->role] ?? ucfirst($activityLog->role))
                                    : 'Sistem' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#7b8c61]">
                                Data
                            </p>

                            <p class="mt-1 text-sm font-bold text-[#173c2a]">
                                {{ $activityLog->table_name
                                    ? ($tableLabels[$activityLog->table_name]
                                        ?? ucwords(str_replace('_', ' ', $activityLog->table_name)))
                                    : '-' }}
                            </p>

                            <p class="mt-0.5 text-xs font-semibold text-[#7b8c61]">
                                ID #{{ $activityLog->record_id ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-[#e4ead7] bg-[#fafcf7] p-5 lg:border-t-0">
                    <h3 class="text-sm font-extrabold text-[#173c2a]">
                        Informasi Akses
                    </h3>

                    <dl class="mt-3 divide-y divide-[#e4ead7]">
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-xs font-semibold text-[#7b8c61]">
                                IP Address
                            </dt>

                            <dd class="font-mono text-xs font-bold text-[#173c2a]">
                                {{ $activityLog->ip_address ?? '-' }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-xs font-semibold text-[#7b8c61]">
                                Perangkat
                            </dt>

                            <dd class="text-xs font-bold text-[#173c2a]">
                                {{ $device['device'] }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-xs font-semibold text-[#7b8c61]">
                                Platform
                            </dt>

                            <dd class="text-xs font-bold text-[#173c2a]">
                                {{ $device['platform'] }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-xs font-semibold text-[#7b8c61]">
                                Browser
                            </dt>

                            <dd class="text-xs font-bold text-[#173c2a]">
                                {{ $device['browser'] }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-[1.35rem] border border-[#dbe5cd] bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-[#e4ead7] px-5 py-4">
                <div>
                    <h2 class="text-sm font-extrabold text-[#173c2a]">
                        Perubahan Data
                    </h2>

                    <p class="mt-0.5 text-xs font-medium text-[#7b8c61]">
                        Nilai sebelum dan sesudah aktivitas.
                    </p>
                </div>

                <span class="text-xs font-bold text-[#7b8c61]">
                    {{ $fields->count() }} field
                </span>
            </div>

            @if ($fields->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] border-collapse">
                        <thead>
                            <tr class="border-b border-[#e4ead7] bg-[#f6f9f1]">
                                <th class="w-[190px] px-5 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#718064]">
                                    Field
                                </th>

                                <th class="px-5 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#718064]">
                                    Sebelum
                                </th>

                                <th class="px-5 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#718064]">
                                    Sesudah
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#edf0e8]">
                            @foreach ($fields as $field)
                                @php
                                    $oldValue = array_key_exists($field, $oldValues)
                                        ? $oldValues[$field]
                                        : null;

                                    $newValue = array_key_exists($field, $newValues)
                                        ? $newValues[$field]
                                        : null;
                                @endphp

                                <tr class="align-top">
                                    <td class="bg-[#fbfcf9] px-5 py-3">
                                        <p class="text-xs font-bold text-[#173c2a]">
                                            {{ $fieldLabels[$field]
                                                ?? ucwords(str_replace('_', ' ', $field)) }}
                                        </p>

                                        <p class="mt-0.5 font-mono text-[10px] text-[#8a9976]">
                                            {{ $field }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-3">
                                        <pre class="max-h-52 overflow-auto whitespace-pre-wrap break-words font-sans text-xs leading-5 text-[#66735b]">{{ $formatValue($oldValue) }}</pre>
                                    </td>

                                    <td class="bg-[#fbfdf8] px-5 py-3">
                                        <pre class="max-h-52 overflow-auto whitespace-pre-wrap break-words font-sans text-xs font-semibold leading-5 text-[#173c2a]">{{ $formatValue($newValue) }}</pre>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-5 py-8 text-center">
                    <p class="text-sm font-bold text-[#173c2a]">
                        Tidak ada perubahan nilai
                    </p>

                    <p class="mt-1 text-xs font-medium text-[#7b8c61]">
                        Aktivitas ini tidak memiliki data sebelum dan sesudah.
                    </p>
                </div>
            @endif
        </section>

        <section class="overflow-hidden rounded-[1.35rem] border border-[#dbe5cd] bg-white shadow-sm">
            <div class="border-b border-[#e4ead7] px-5 py-3.5">
                <h2 class="text-sm font-extrabold text-[#173c2a]">
                    User Agent
                </h2>
            </div>

            <div class="px-5 py-4">
                <p class="break-all font-mono text-[11px] leading-5 text-[#66735b]">
                    {{ $activityLog->user_agent ?? '-' }}
                </p>
            </div>
        </section>
    </div>
@endsection