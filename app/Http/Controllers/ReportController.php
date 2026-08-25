<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validateFilters($request);

        $query = $this->buildQuery($filters);

        $summary = $this->buildSummary(clone $query);

        $transactions = (clone $query)
            ->latest('transaction_date')
            ->paginate(15)
            ->withQueryString();

        return view('reports.index', compact(
            'transactions',
            'summary',
            'filters'
        ));
    }

    public function print(Request $request): View
    {
        $filters = $this->validateFilters($request);

        $query = $this->buildQuery($filters);

        $summary = $this->buildSummary(clone $query);

        $transactions = (clone $query)
            ->latest('transaction_date')
            ->get();

        return view('reports.print', compact(
            'transactions',
            'summary',
            'filters'
        ));
    }

    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
            'status' => [
                'nullable',
                'in:berhasil,gagal,dibatalkan',
            ],
        ]);
    }

    private function buildQuery(array $filters): Builder
    {
        return Transaction::query()
            ->with([
                'order.user',
                'payment',
            ])
            ->when(
                ! empty($filters['start_date']),
                function (Builder $query) use ($filters): void {
                    $query->whereDate(
                        'transaction_date',
                        '>=',
                        $filters['start_date']
                    );
                }
            )
            ->when(
                ! empty($filters['end_date']),
                function (Builder $query) use ($filters): void {
                    $query->whereDate(
                        'transaction_date',
                        '<=',
                        $filters['end_date']
                    );
                }
            )
            ->when(
                ! empty($filters['status']),
                function (Builder $query) use ($filters): void {
                    $query->where('status', $filters['status']);
                }
            );
    }

    private function buildSummary(Builder $query): array
    {
        return [
            'total_transactions' => (clone $query)->count(),

            'successful_transactions' => (clone $query)
                ->where('status', 'berhasil')
                ->count(),

            'failed_transactions' => (clone $query)
                ->where('status', 'gagal')
                ->count(),

            'cancelled_transactions' => (clone $query)
                ->where('status', 'dibatalkan')
                ->count(),

            'total_revenue' => (clone $query)
                ->where('status', 'berhasil')
                ->sum('total_amount'),
        ];
    }
}