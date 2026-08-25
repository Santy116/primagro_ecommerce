@extends($layout)

@section('title', 'Notifikasi - PT Primer Agro Lestari')
@section('page_title', 'Notifikasi')

@section('content')
    @php
        $userRole = auth()->user()?->role;

        $backRoute = match ($userRole) {
            'admin' => 'admin.dashboard',
            'pemilik' => 'pemilik.dashboard',
            default => 'home',
        };
    @endphp

    <section class="{{ $userRole === 'pelanggan' ? 'bg-[#f7f9f2] py-10 sm:py-14 lg:py-16' : '' }}">
        <div class="{{ $userRole === 'pelanggan' ? 'mx-auto max-w-5xl px-5 sm:px-6 lg:px-8' : '' }}">
            <div class="overflow-hidden rounded-[2rem] border border-[#dfe9c7] bg-white shadow-sm">
                <div class="border-b border-[#e7eddd] px-5 py-6 sm:px-7">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#8fb339]">
                                Pusat Notifikasi
                            </p>

                            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-[#173c2a] sm:text-3xl">
                                Notifikasi
                            </h1>

                            <p class="mt-2 text-sm leading-6 text-[#6b795f]">
                                Lihat informasi terbaru yang berkaitan dengan aktivitas akun Anda.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <div class="rounded-full bg-[#eef4e6] px-4 py-2 text-sm font-bold text-[#6f8f2a]">
                                {{ $unreadCount }} belum dibaca
                            </div>

                            @if ($unreadCount > 0)
                                <form
                                    method="POST"
                                    action="{{ route('notifications.read-all') }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="inline-flex h-10 items-center justify-center rounded-full border border-[#cddcb4] bg-white px-4 text-sm font-bold text-[#35573f] transition hover:border-[#8fb339] hover:bg-[#f7f9f2]"
                                    >
                                        Tandai Semua Dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                @if (session('status'))
                    <div class="border-b border-[#dfe9c7] bg-[#f3f8e9] px-5 py-4 text-sm font-semibold text-[#5f7d25] sm:px-7">
                        {{ session('status') }}
                    </div>
                @endif

                <div>
                    @forelse ($notifications as $notification)
                        @php
                            $data = $notification->data ?? [];

                            $title = $data['title']
                                ?? 'Notifikasi';

                            $message = $data['message']
                                ?? 'Terdapat informasi terbaru pada akun Anda.';

                            $url = $data['url']
                                ?? null;

                            $actionLabel = $data['action_label']
                                ?? 'Lihat Detail';

                            $isUnread = is_null($notification->read_at);
                        @endphp

                        <div class="border-b border-[#edf0e8] px-5 py-5 last:border-b-0 sm:px-7 {{ $isUnread ? 'bg-[#fbfdf7]' : 'bg-white' }}">
                            <div class="flex gap-4">
                                <div class="mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $isUnread ? 'bg-[#eaf1dc] text-[#73952f]' : 'bg-[#f2f4ef] text-[#85907b]' }}">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9a6 6 0 0 0-12 0v.75a8.967 8.967 0 0 1-2.311 6.022 23.848 23.848 0 0 0 5.454 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"
                                        />
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h2 class="text-sm font-extrabold text-[#173c2a] sm:text-base">
                                                    {{ $title }}
                                                </h2>

                                                @if ($isUnread)
                                                    <span class="rounded-full bg-[#8fb339] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-white">
                                                        Baru
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="mt-2 text-sm leading-6 text-[#66735b]">
                                                {{ $message }}
                                            </p>
                                        </div>

                                        <p class="shrink-0 text-xs font-medium text-[#909a87]">
                                            {{ $notification->created_at?->diffForHumans() }}
                                        </p>
                                    </div>

                                    <div class="mt-4 flex flex-wrap items-center gap-3">
                                        @if ($url)
                                            <a
                                                href="{{ $url }}"
                                                class="inline-flex h-9 items-center justify-center rounded-full bg-[#173c2a] px-4 text-xs font-bold text-white transition hover:bg-[#244f39]"
                                            >
                                                {{ $actionLabel }}
                                            </a>
                                        @endif

                                        @if ($isUnread)
                                            <form
                                                method="POST"
                                                action="{{ route('notifications.read', $notification->id) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="inline-flex h-9 items-center justify-center rounded-full border border-[#cddcb4] bg-white px-4 text-xs font-bold text-[#5d6f50] transition hover:border-[#8fb339] hover:bg-[#f7f9f2]"
                                                >
                                                    Tandai Dibaca
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs font-semibold text-[#8c9882]">
                                                Sudah dibaca
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-14 text-center sm:px-7 sm:py-16">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#eef4e6] text-[#7da22e]">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-8 w-8"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9a6 6 0 0 0-12 0v.75a8.967 8.967 0 0 1-2.311 6.022 23.848 23.848 0 0 0 5.454 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"
                                    />
                                </svg>
                            </div>

                            <h2 class="mt-5 text-xl font-extrabold text-[#173c2a]">
                                Belum Ada Notifikasi
                            </h2>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#748264]">
                                Informasi mengenai pesanan, pembayaran, stok, dan aktivitas penting akan ditampilkan di sini.
                            </p>

                            <a
                                href="{{ route($backRoute) }}"
                                class="mt-6 inline-flex h-10 items-center justify-center rounded-full border border-[#cddcb4] bg-white px-5 text-sm font-bold text-[#35573f] transition hover:border-[#8fb339] hover:bg-[#f7f9f2]"
                            >
                                Kembali
                            </a>
                        </div>
                    @endforelse
                </div>

                @if ($notifications->hasPages())
                    <div class="border-t border-[#e7eddd] px-5 py-5 sm:px-7">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection