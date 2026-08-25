@extends('layouts.public.app')

@section('title', 'Bantuan - PT Primer Agro Lestari')

@section('content')
    <section class="bg-white py-10 sm:py-14 lg:py-16">
        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <x-public.section-badge>
                    Bantuan
                </x-public.section-badge>

                <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-[#173c2a] sm:text-4xl lg:text-5xl">
                    Pusat Bantuan
                </h1>

                <p class="mt-4 text-sm leading-7 text-[#5d6f50] sm:text-base">
                    Temukan informasi mengenai akun, pemesanan, pembayaran, pengiriman, dan penggunaan website PT Primer Agro Lestari.
                </p>
            </div>
        </div>
    </section>

    <section class="bg-[#f7f9f2] py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-[1.5rem] border border-[#dfe9c7] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-extrabold text-[#173c2a]">
                        Akun
                    </h2>

                    <div class="mt-4 space-y-2 text-sm leading-6 text-[#66735b]">
                        <p>Membuat dan masuk ke akun pelanggan.</p>
                        <p>Melakukan verifikasi email.</p>
                        <p>Mengubah informasi profil dan password.</p>
                        <p>Mengatur alamat tersimpan.</p>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#dfe9c7] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-extrabold text-[#173c2a]">
                        Pemesanan
                    </h2>

                    <div class="mt-4 space-y-2 text-sm leading-6 text-[#66735b]">
                        <p>Pilih produk yang tersedia pada katalog.</p>
                        <p>Tambahkan produk ke keranjang.</p>
                        <p>Periksa kembali pesanan sebelum checkout.</p>
                        <p>Pantau pesanan melalui menu Pesanan Saya.</p>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#dfe9c7] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-extrabold text-[#173c2a]">
                        Pembayaran
                    </h2>

                    <div class="mt-4 space-y-2 text-sm leading-6 text-[#66735b]">
                        <p>Pembayaran dilakukan melalui detail pesanan.</p>
                        <p>Status pembayaran ditampilkan pada pesanan terkait.</p>
                        <p>Informasi pembayaran akan menyesuaikan sistem Payment Gateway.</p>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#dfe9c7] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-extrabold text-[#173c2a]">
                        Pengiriman
                    </h2>

                    <div class="mt-4 space-y-2 text-sm leading-6 text-[#66735b]">
                        <p>Pastikan nama penerima dan nomor telepon benar.</p>
                        <p>Gunakan alamat pengiriman yang lengkap.</p>
                        <p>Status pengiriman dapat dilihat pada detail pesanan.</p>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#dfe9c7] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-extrabold text-[#173c2a]">
                        Produk
                    </h2>

                    <div class="mt-4 space-y-2 text-sm leading-6 text-[#66735b]">
                        <p>Informasi harga dan ukuran tersedia pada katalog.</p>
                        <p>Informasi lengkap tersedia pada detail produk.</p>
                        <p>Ketersediaan produk mengikuti stok pada sistem.</p>
                    </div>
                </div>

                <div class="rounded-[1.5rem] bg-[#173c2a] p-6 text-white shadow-sm">
                    <h2 class="text-lg font-extrabold">
                        Butuh Bantuan Lebih Lanjut?
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-white/70">
                        Hubungi PT Primer Agro Lestari apabila informasi yang Anda cari belum tersedia.
                    </p>

                    <a
                        href="{{ route('contact') }}"
                        class="mt-5 inline-flex h-10 items-center justify-center rounded-xl bg-[#b8d57b] px-5 text-sm font-bold text-[#173c2a] transition hover:bg-[#d5ee9b]"
                    >
                        Hubungi Kami
                    </a>
                </div>
            </div>

            <div class="mt-8 rounded-[1.75rem] border border-[#dfe9c7] bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-xl font-extrabold text-[#173c2a]">
                    Pertanyaan Umum
                </h2>

                <div class="mt-5 divide-y divide-[#e7eddd]">
                    <details class="py-4">
                        <summary class="cursor-pointer text-sm font-bold text-[#173c2a]">
                            Apakah saya harus memiliki akun untuk melihat produk?
                        </summary>

                        <p class="mt-3 text-sm leading-6 text-[#66735b]">
                            Tidak. Katalog produk dan informasi perusahaan dapat dilihat tanpa masuk ke akun.
                        </p>
                    </details>

                    <details class="py-4">
                        <summary class="cursor-pointer text-sm font-bold text-[#173c2a]">
                            Apakah saya harus login untuk melakukan checkout?
                        </summary>

                        <p class="mt-3 text-sm leading-6 text-[#66735b]">
                            Ya. Checkout dilakukan menggunakan akun pelanggan aktif yang telah memenuhi persyaratan verifikasi.
                        </p>
                    </details>

                    <details class="py-4">
                        <summary class="cursor-pointer text-sm font-bold text-[#173c2a]">
                            Di mana saya dapat melihat pesanan?
                        </summary>

                        <p class="mt-3 text-sm leading-6 text-[#66735b]">
                            Setelah masuk sebagai pelanggan, buka menu Pesanan Saya pada menu akun.
                        </p>
                    </details>

                    <details class="py-4">
                        <summary class="cursor-pointer text-sm font-bold text-[#173c2a]">
                            Bagaimana cara mengatur alamat?
                        </summary>

                        <p class="mt-3 text-sm leading-6 text-[#66735b]">
                            Buka menu Alamat Saya untuk menambah, mengubah, menghapus, atau menentukan alamat utama.
                        </p>
                    </details>
                </div>
            </div>
        </div>
    </section>
@endsection