@props([
    'variant' => 'dashboard',
])

@php
    $notificationUser = auth()->user();

    $recentNotifications = $notificationUser
        ? $notificationUser
            ->notifications()
            ->latest()
            ->limit(5)
            ->get()
        : collect();

    $notificationUnreadCount = $notificationUser
        ? $notificationUser
            ->unreadNotifications()
            ->count()
        : 0;

    $isPublicVariant = $variant === 'public';

    $summaryClass = $isPublicVariant
        ? 'relative inline-flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-[#dfe9c7] text-[#254832] transition hover:bg-[#eaf1dc] sm:h-11 sm:w-11'
        : 'relative flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-xl border border-[#dbe5cd] text-[#173c2a] transition hover:bg-[#f7f9f2]';

    $dropdownClass = $isPublicVariant
        ? 'absolute right-0 z-50 mt-3 w-[340px] max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-[#e4ead7] bg-white shadow-xl'
        : 'absolute right-0 top-12 z-50 w-[340px] max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-[#dbe5cd] bg-white shadow-xl';
@endphp

@if ($notificationUser)
    <details class="group relative">
        <summary
            title="Notifikasi"
            class="{{ $summaryClass }}"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.9"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M18 9.5a6 6 0 1 0-12 0c0 7-2 7.5-2 7.5h16s-2-.5-2-7.5Z"
                />

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M10 20a2 2 0 0 0 4 0"
                />
            </svg>

            @if ($notificationUnreadCount > 0)
                <span
                    class="absolute -right-1 -top-1 inline-flex min-h-[18px] min-w-[18px] items-center justify-center rounded-full bg-[#d95c50] px-1 text-[10px] font-extrabold leading-none text-white ring-2 ring-white"
                >
                    {{ $notificationUnreadCount > 99 ? '99+' : $notificationUnreadCount }}
                </span>
            @endif
        </summary>

        <div class="{{ $dropdownClass }}">
            <div class="flex items-center justify-between border-b border-[#e4ead7] px-4 py-3.5">
                <div>
                    <p class="text-sm font-extrabold text-[#173c2a]">
                        Notifikasi
                    </p>

                    <p class="mt-0.5 text-[11px] font-medium text-[#8a967f]">
                        Informasi terbaru akun Anda
                    </p>
                </div>

                <span class="rounded-full bg-[#eef4e6] px-2.5 py-1 text-[11px] font-bold text-[#6f8f2a]">
                    {{ $notificationUnreadCount }} baru
                </span>
            </div>

            <div class="max-h-[360px] overflow-y-auto">
                @forelse ($recentNotifications as $notification)
                    @php
                        $notificationData = $notification->data ?? [];

                        $notificationTitle = $notificationData['title']
                            ?? 'Notifikasi';

                        $notificationMessage = $notificationData['message']
                            ?? 'Terdapat informasi terbaru pada akun Anda.';

                        $notificationUrl = $notificationData['url']
                            ?? null;

                        $notificationActionLabel = $notificationData['action_label']
                            ?? 'Lihat';

                        $notificationIsUnread = is_null($notification->read_at);
                    @endphp

                    <div
                        class="border-b border-[#edf0e8] px-4 py-4 last:border-b-0 {{ $notificationIsUnread ? 'bg-[#fbfdf7]' : 'bg-white' }}"
                    >
                        <div class="flex gap-3">
                            <div
                                class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $notificationIsUnread ? 'bg-[#eaf1dc] text-[#73952f]' : 'bg-[#f2f4ef] text-[#8b9683]' }}"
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
                                        d="M18 9.5a6 6 0 1 0-12 0c0 7-2 7.5-2 7.5h16s-2-.5-2-7.5Z"
                                    />
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="line-clamp-1 text-sm font-extrabold text-[#173c2a]">
                                        {{ $notificationTitle }}
                                    </p>

                                    @if ($notificationIsUnread)
                                        <span
                                            class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#8fb339]"
                                            title="Belum dibaca"
                                        ></span>
                                    @endif
                                </div>

                                <p class="mt-1 line-clamp-2 text-xs leading-5 text-[#6f7d64]">
                                    {{ $notificationMessage }}
                                </p>

                                <p class="mt-2 text-[11px] font-medium text-[#99a28f]">
                                    {{ $notification->created_at?->diffForHumans() }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center gap-3">
                                    @if ($notificationUrl)
                                        <a
                                            href="{{ $notificationUrl }}"
                                            class="text-xs font-bold text-[#6f8f2a] transition hover:text-[#173c2a]"
                                        >
                                            {{ $notificationActionLabel }}
                                        </a>
                                    @endif

                                    @if ($notificationIsUnread)
                                        <form
                                            method="POST"
                                            action="{{ route('notifications.read', $notification->id) }}"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="text-xs font-semibold text-[#7b8c61] transition hover:text-[#173c2a]"
                                            >
                                                Tandai dibaca
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#eef4e6] text-[#7da22e]">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M18 9.5a6 6 0 1 0-12 0c0 7-2 7.5-2 7.5h16s-2-.5-2-7.5Z"
                                />
                            </svg>
                        </div>

                        <p class="mt-3 text-sm font-extrabold text-[#173c2a]">
                            Belum ada notifikasi
                        </p>

                        <p class="mx-auto mt-1 max-w-[240px] text-xs leading-5 text-[#7b8c61]">
                            Notifikasi baru akan ditampilkan di sini.
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="border-t border-[#edf0e8] bg-[#fbfcf9] px-4 py-3">
                <div class="flex items-center justify-between gap-3">
                    <a
                        href="{{ route('notifications.index') }}"
                        class="text-xs font-extrabold text-[#6f8f2a] transition hover:text-[#173c2a]"
                    >
                        Lihat Semua Notifikasi
                    </a>

                    @if ($notificationUnreadCount > 0)
                        <form
                            method="POST"
                            action="{{ route('notifications.read-all') }}"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="text-xs font-semibold text-[#7b8c61] transition hover:text-[#173c2a]"
                            >
                                Baca Semua
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </details>
@endif