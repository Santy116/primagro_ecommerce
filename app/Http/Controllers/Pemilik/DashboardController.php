<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $summary = [
            'total_orders' => Order::count(),

            'total_transactions' => Transaction::count(),

            'successful_transactions' => Transaction::query()
                ->where('status', 'berhasil')
                ->count(),

            'total_revenue' => Transaction::query()
                ->where('status', 'berhasil')
                ->sum('total_amount'),
        ];

        $latestTransactions = Transaction::query()
            ->with([
                'order.user',
                'payment',
            ])
            ->latest('transaction_date')
            ->limit(5)
            ->get();

        return view('pemilik.dashboard', compact(
            'summary',
            'latestTransactions'
        ));
    }
}