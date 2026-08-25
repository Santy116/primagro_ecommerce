@props([
    'products',
])

<section class="relative overflow-hidden bg-[#f7f9f2] py-16 sm:py-20 lg:py-24">
    <div class="absolute left-0 top-0 h-72 w-72 rounded-full bg-[#8fb339]/10 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-[#dfe9c7]/70 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="mb-12 flex flex-col gap-6 lg:mb-14 lg:flex-row lg:items-end lg:justify-between">
            <x-public.section-heading
                align="left"
                :badge="ui_text('home.product_label', 'Produk')"
                :title="ui_text('home.product_title', 'Koleksi Produk Kami')"
                :subtitle="ui_text('home.product_subtitle', 'Produk berbasis sereh wangi dan agribisnis PT Primer Agro Lestari.')"
            />

            <div class="hidden lg:block">
                <x-public.buttons.outline :href="route('products')">
                    {{ ui_text('button.view_all_products', 'Lihat Semua Produk') }}

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </x-public.buttons.outline>
            </div>
        </div>

        <div class="rounded-[2.5rem] bg-white/70 p-4 shadow-sm ring-1 ring-[#e4ead7] sm:p-6 lg:p-8">
            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3">
                @forelse ($products as $product)
                    <x-public.cards.product-card :product="$product" />
                @empty
                    <div class="col-span-full rounded-[2rem] border border-dashed border-[#dfe9c7] bg-white p-10 text-center">
                        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-[#eaf1dc] text-[#8fb339]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7.5 12 3 4 7.5m16 0L12 12m8-4.5v9L12 21m0-9L4 7.5m8 4.5v9M4 7.5v9L12 21" />
                            </svg>
                        </div>

                        <p class="text-base font-semibold text-[#173c2a]">
                            {{ ui_text('home.no_products', 'Produk belum tersedia.') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="mt-10 text-center lg:hidden">
            <x-public.buttons.outline :href="route('products')">
                {{ ui_text('button.view_all_products', 'Lihat Semua Produk') }}

                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </x-public.buttons.outline>
        </div>
    </div>
</section>