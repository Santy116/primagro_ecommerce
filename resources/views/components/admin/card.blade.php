@props([
    'title' => null,
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-[2rem] border border-[#cddcb4] bg-white p-5 shadow-sm sm:p-6']) }}>
    @if ($title || $subtitle || isset($header))
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                @if ($title)
                    <h3 class="truncate text-lg font-bold text-[#173c2a]">
                        {{ $title }}
                    </h3>
                @endif

                @if ($subtitle)
                    <p class="mt-1 text-sm font-semibold text-[#7b8c61]">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            @isset($header)
                <div class="shrink-0">
                    {{ $header }}
                </div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</div>