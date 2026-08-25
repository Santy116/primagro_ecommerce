@extends('layouts.public.app')

@section('title', 'Kontak - PT Primer Agro Lestari')

@section('content')
    @php
        $profile = $companyProfile ?? \App\Models\CompanyProfile::first();

        $address = $profile?->address ?? 'Jl. Sindangsari, Kecamatan Cimerak, Kabupaten Pangandaran, Jawa Barat';
        $email = $profile?->email ?? 'marketingprimagro@gmail.com';
        $phone = $profile?->phone ?? '021-30029706';
        $instagram = $profile?->instagram ?? 'https://www.instagram.com/primagro.id/';

        $mapsQuery = urlencode($address);
        $mapsEmbedUrl = "https://www.google.com/maps?q={$mapsQuery}&output=embed";
    @endphp

    <section class="bg-[#f7f9f2] py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <x-public.section-badge>
                    {{ ui_text('contact.badge', 'Kontak') }}
                </x-public.section-badge>

                <h1 class="mt-4 text-3xl font-bold leading-tight text-[#173c2a] sm:text-4xl">
                    {{ ui_text('contact.title', 'Hubungi PT Primer Agro Lestari') }}
                </h1>

                <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-[#5d6f50] sm:text-base">
                    {{ ui_text('contact.subtitle', 'Hubungi kami untuk informasi produk, pemesanan, dan kerja sama bisnis.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-[0.9fr_1.1fr]">
                <div class="space-y-4">
                    <div class="rounded-[1.5rem] border border-[#dfe9c7] bg-white p-5 shadow-sm">
                        <h2 class="text-xl font-bold text-[#173c2a]">
                            {{ ui_text('contact.info_title', 'Informasi Kontak') }}
                        </h2>

                        <div class="mt-4 space-y-3">
                            <div class="flex gap-3 rounded-2xl bg-[#f7f9f2] p-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z" />
                                        <circle cx="12" cy="10" r="2.5" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-sm font-bold text-[#173c2a]">
                                        {{ ui_text('contact.address_title', 'Alamat') }}
                                    </p>

                                    <p class="mt-1 text-sm leading-6 text-[#5d6f50]">
                                        {{ $address }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-3 rounded-2xl bg-[#f7f9f2] p-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5.5 7 6.5 5 6.5-5" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#173c2a]">
                                        Email
                                    </p>

                                    <a href="mailto:{{ $email }}" class="mt-1 block break-words text-sm leading-6 text-[#5d6f50] transition hover:text-[#8fb339]">
                                        {{ $email }}
                                    </a>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                                <div class="flex gap-3 rounded-2xl bg-[#f7f9f2] p-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.6 4.8 8.8 4a1.4 1.4 0 0 1 1.7.7l1 2.1a1.4 1.4 0 0 1-.3 1.6l-1.1 1.1a10.4 10.4 0 0 0 4.4 4.4l1.1-1.1a1.4 1.4 0 0 1 1.6-.3l2.1 1a1.4 1.4 0 0 1 .7 1.7l-.8 2.2a2.2 2.2 0 0 1-2.4 1.4A15.8 15.8 0 0 1 5.2 7.2a2.2 2.2 0 0 1 1.4-2.4Z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-sm font-bold text-[#173c2a]">
                                            {{ ui_text('contact.phone_title', 'Telepon') }}
                                        </p>

                                        <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="mt-1 block text-sm leading-6 text-[#5d6f50] transition hover:text-[#8fb339]">
                                            {{ $phone }}
                                        </a>
                                    </div>
                                </div>

                                @if (! empty($instagram) && $instagram !== '#')
                                    <div class="flex gap-3 rounded-2xl bg-[#f7f9f2] p-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <rect width="16" height="16" x="4" y="4" rx="4" />
                                                <circle cx="12" cy="12" r="3.2" />
                                                <path stroke-linecap="round" d="M16.8 7.2h.01" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-sm font-bold text-[#173c2a]">
                                                Instagram
                                            </p>

                                            <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="mt-1 block text-sm leading-6 text-[#5d6f50] transition hover:text-[#8fb339]">
                                                primagro.id
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-[1.5rem] border border-[#dfe9c7] bg-white p-3 shadow-sm">
                        <iframe
                            src="{{ $mapsEmbedUrl }}"
                            width="100%"
                            height="220"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="block w-full rounded-[1.2rem]"
                        ></iframe>
                    </div>
                </div>

                <div class="rounded-[1.5rem] border border-[#cddcb4] bg-[#eaf1dc] p-5 shadow-sm sm:p-6 lg:-mt-3">
                    <h2 class="text-xl font-bold text-[#173c2a]">
                        {{ ui_text('contact.form_title', 'Kirim Pertanyaan') }}
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-[#5d6f50]">
                        {{ ui_text('contact.form_subtitle', 'Isi form berikut untuk informasi produk atau kerja sama.') }}
                    </p>

                    <form action="mailto:{{ $email }}" method="POST" enctype="text/plain" class="mt-5 grid gap-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-1.5 block text-sm font-semibold text-[#173c2a]">
                                    {{ ui_text('contact.name_label', 'Nama') }}
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="Nama"
                                    class="h-11 w-full rounded-full border border-[#cddcb4] bg-white px-4 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                                    placeholder="{{ ui_text('contact.name_placeholder', 'Masukkan nama') }}"
                                >
                            </div>

                            <div>
                                <label for="customer_email" class="mb-1.5 block text-sm font-semibold text-[#173c2a]">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="customer_email"
                                    name="Email"
                                    class="h-11 w-full rounded-full border border-[#cddcb4] bg-white px-4 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                                    placeholder="{{ ui_text('contact.email_placeholder', 'Masukkan email') }}"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="mb-1.5 block text-sm font-semibold text-[#173c2a]">
                                {{ ui_text('contact.subject_label', 'Subjek') }}
                            </label>

                            <input
                                type="text"
                                id="subject"
                                name="Subjek"
                                class="h-11 w-full rounded-full border border-[#cddcb4] bg-white px-4 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                                placeholder="{{ ui_text('contact.subject_placeholder', 'Informasi pemesanan produk') }}"
                            >
                        </div>

                        <div>
                            <label for="message" class="mb-1.5 block text-sm font-semibold text-[#173c2a]">
                                {{ ui_text('contact.message_label', 'Pesan') }}
                            </label>

                            <textarea
                                id="message"
                                name="Pesan"
                                rows="5"
                                class="w-full resize-none rounded-[1.25rem] border border-[#cddcb4] bg-white px-4 py-3 text-sm text-[#173c2a] outline-none transition focus:border-[#8fb339] focus:ring-2 focus:ring-[#8fb339]/20"
                                placeholder="{{ ui_text('contact.message_placeholder', 'Tulis pesan atau kebutuhan Anda') }}"
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            class="inline-flex h-11 w-full items-center justify-center rounded-full bg-[#8fb339] px-7 text-sm font-bold text-white shadow-sm transition hover:bg-[#789b2f] sm:w-auto"
                        >
                            {{ ui_text('contact.submit_button', 'Kirim Pesan') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection