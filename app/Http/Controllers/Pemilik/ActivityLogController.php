<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Aktivitas yang memiliki dampak operasional atau finansial penting.
     *
     * @var array<int, string>
     */
    private const CRITICAL_ACTIVITIES = [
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

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
            'role' => [
                'nullable',
                'in:admin,pemilik,pelanggan,system',
            ],
            'activity' => [
                'nullable',
                'string',
                'max:100',
            ],
            'table' => [
                'nullable',
                'string',
                'max:100',
            ],
            'scope' => [
                'nullable',
                'in:all,critical',
            ],
            'date_from' => [
                'nullable',
                'date',
            ],
            'date_to' => [
                'nullable',
                'date',
            ],
        ]);

        $activities = ActivityLog::query()
            ->with('user:id,name,email,role')
            ->when(
                filled($validated['search'] ?? null),
                function ($query) use ($validated): void {
                    $search = $validated['search'];

                    $query->where(function ($subQuery) use ($search): void {
                        $subQuery
                            ->where('activity', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%")
                            ->orWhere('table_name', 'like', "%{$search}%")
                            ->orWhere('record_id', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search): void {
                                $userQuery
                                    ->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
                }
            )
            ->when(
                filled($validated['role'] ?? null),
                function ($query) use ($validated): void {
                    if ($validated['role'] === 'system') {
                        $query->whereNull('user_id');

                        return;
                    }

                    $query->where('role', $validated['role']);
                }
            )
            ->when(
                filled($validated['activity'] ?? null),
                fn ($query) => $query->where(
                    'activity',
                    $validated['activity']
                )
            )
            ->when(
                filled($validated['table'] ?? null),
                fn ($query) => $query->where(
                    'table_name',
                    $validated['table']
                )
            )
            ->when(
                ($validated['scope'] ?? 'all') === 'critical',
                fn ($query) => $query->whereIn(
                    'activity',
                    self::CRITICAL_ACTIVITIES
                )
            )
            ->when(
                filled($validated['date_from'] ?? null),
                fn ($query) => $query->whereDate(
                    'created_at',
                    '>=',
                    $validated['date_from']
                )
            )
            ->when(
                filled($validated['date_to'] ?? null),
                fn ($query) => $query->whereDate(
                    'created_at',
                    '<=',
                    $validated['date_to']
                )
            )
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        $activityOptions = ActivityLog::query()
            ->whereNotNull('activity')
            ->distinct()
            ->orderBy('activity')
            ->pluck('activity');

        $tableOptions = ActivityLog::query()
            ->whereNotNull('table_name')
            ->distinct()
            ->orderBy('table_name')
            ->pluck('table_name');

        $summary = [
            'total' => ActivityLog::query()->count(),

            'today' => ActivityLog::query()
                ->whereDate('created_at', Carbon::today())
                ->count(),

            'critical' => ActivityLog::query()
                ->whereIn(
                    'activity',
                    self::CRITICAL_ACTIVITIES
                )
                ->count(),

            'actors' => ActivityLog::query()
                ->whereNotNull('user_id')
                ->distinct()
                ->count('user_id'),
        ];

        return view(
            'pemilik.activities.index',
            compact(
                'activities',
                'activityOptions',
                'tableOptions',
                'summary'
            )
        );
    }

    public function show(ActivityLog $activityLog): View
    {
        $activityLog->load(
            'user:id,name,email,role'
        );

        $device = [
            'browser' => $this->detectBrowser(
                $activityLog->user_agent
            ),
            'platform' => $this->detectPlatform(
                $activityLog->user_agent
            ),
            'device' => $this->detectDevice(
                $activityLog->user_agent
            ),
        ];

        return view(
            'pemilik.activities.show',
            compact(
                'activityLog',
                'device'
            )
        );
    }

    private function detectBrowser(?string $userAgent): string
    {
        if (blank($userAgent)) {
            return '-';
        }

        return match (true) {
            Str::contains($userAgent, 'Edg/') => 'Microsoft Edge',
            Str::contains($userAgent, ['OPR/', 'Opera']) => 'Opera',
            Str::contains($userAgent, 'Chrome/') => 'Google Chrome',
            Str::contains($userAgent, 'Firefox/') => 'Mozilla Firefox',
            Str::contains($userAgent, 'Safari/') => 'Safari',
            default => 'Browser lainnya',
        };
    }

    private function detectPlatform(?string $userAgent): string
    {
        if (blank($userAgent)) {
            return '-';
        }

        return match (true) {
            Str::contains($userAgent, 'Windows') => 'Windows',
            Str::contains($userAgent, 'Android') => 'Android',
            Str::contains($userAgent, 'iPad') => 'iPadOS',
            Str::contains($userAgent, 'iPhone') => 'iOS',
            Str::contains($userAgent, 'Mac OS X') => 'macOS',
            Str::contains($userAgent, 'Linux') => 'Linux',
            default => 'Platform lainnya',
        };
    }

    private function detectDevice(?string $userAgent): string
    {
        if (blank($userAgent)) {
            return '-';
        }

        if (
            Str::contains(
                $userAgent,
                ['iPad', 'Tablet']
            )
        ) {
            return 'Tablet';
        }

        if (
            Str::contains(
                $userAgent,
                ['Mobile', 'Android', 'iPhone']
            )
        ) {
            return 'Mobile';
        }

        return 'Desktop';
    }
}