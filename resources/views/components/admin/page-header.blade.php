@props([
    'title',
    'subtitle' => null,
    'backHref' => null,
    'backLabel' => 'Kembali',
])

<div {{ $attributes->merge(['class' => 'mb-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between']) }}>
    <div class="min-w-0">
        <h2 class="truncate text-2xl font-bold text-[#173c2a]">
            {{ $title }}
        </h2>

        @if ($subtitle)
            <p class="mt-1 text-sm font-semibold text-[#7b8c61]">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if ($backHref || isset($actions))
        <div class="flex flex-wrap items-center gap-3">
            @if ($backHref)
                <a
                    href="{{ $backHref }}"
                    class="inline-flex h-11 items-center justify-center gap-2 rounded-full border border-[#cddcb4] bg-white px-5 text-sm font-bold text-[#5d6f50] shadow-sm transition hover:bg-[#eaf1dc] hover:text-[#173c2a]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>

                    {{ $backLabel }}
                </a>
            @endif

            @isset($actions)
                {{ $actions }}
            @endisset
        </div>
    @endif
</div>