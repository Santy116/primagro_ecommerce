<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laporan Penjualan - PT Primer Agro Lestari</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 14mm;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: #173c2a;
            font-size: 11px;
            line-height: 1.35;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .toolbar {
            border-bottom: 1px solid #dbe5cd;
            background: #f4f8ee;
        }

        .toolbar-inner {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .toolbar-button {
            display: inline-flex;
            height: 38px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border-radius: 999px;
            padding: 0 18px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar-button-secondary {
            border: 1px solid #cddcb4;
            background: #ffffff;
            color: #173c2a;
        }

        .toolbar-button-primary {
            border: 1px solid #173c2a;
            background: #173c2a;
            color: #ffffff;
        }

        .report-container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 24px;
        }

        .report-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            padding-bottom: 12px;
            border-bottom: 2px solid #173c2a;
        }

        .report-brand {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .report-logo {
            width: auto;
            height: 55px;
            object-fit: contain;
        }

        .company-name {
            margin: 0;
            font-size: 20px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: 0.04em;
            color: #173c2a;
            text-transform: uppercase;
        }

        .report-title {
            margin: 5px 0 0;
            font-size: 13px;
            font-weight: 700;
            color: #6f7d3c;
        }

        .report-meta {
            min-width: 280px;
            border-collapse: collapse;
        }

        .report-meta td {
            padding: 2px 0 2px 12px;
            font-size: 10px;
            vertical-align: top;
        }

        .report-meta td:first-child {
            width: 90px;
            padding-left: 0;
            color: #68775c;
            font-weight: 700;
        }

        .report-meta td:nth-child(2) {
            width: 8px;
            color: #68775c;
        }

        .report-meta td:last-child {
            color: #173c2a;
            font-weight: 700;
        }

        .summary-table {
            width: 100%;
            margin-top: 13px;
            border-collapse: collapse;
            border: 1px solid #cddcb4;
        }

        .summary-table td {
            padding: 8px 12px;
            border-right: 1px solid #dbe5cd;
            background: #f8faf5;
            vertical-align: middle;
        }

        .summary-table td:last-child {
            border-right: 0;
        }

        .summary-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            white-space: nowrap;
        }

        .summary-label {
            color: #63705a;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .summary-value {
            color: #173c2a;
            font-size: 14px;
            font-weight: 800;
        }

        .summary-success {
            color: #6f8f2a;
        }

        .summary-failed {
            color: #b9483f;
        }

        .summary-cancelled {
            color: #80664d;
        }

        .section-heading {
            margin: 15px 0 6px;
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 15px;
        }

        .section-title {
            margin: 0;
            font-size: 11px;
            font-weight: 800;
            color: #173c2a;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .section-description {
            margin: 0;
            font-size: 9px;
            color: #7b8c61;
            font-weight: 600;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #cfd9c3;
            vertical-align: middle;
        }

        .report-table th {
            padding: 7px 7px;
            background: #173c2a;
            color: #ffffff;
            font-size: 9px;
            line-height: 1.2;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .report-table td {
            padding: 6px 7px;
            color: #243d2d;
            font-size: 9.5px;
            line-height: 1.3;
            background: #ffffff;
            word-wrap: break-word;
        }

        .report-table tbody tr:nth-child(even) td {
            background: #fafcf8;
        }

        .cell-primary {
            font-weight: 700;
            color: #173c2a;
        }

        .cell-secondary {
            margin-top: 1px;
            color: #728066;
            font-size: 8.5px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .nowrap {
            white-space: nowrap;
        }

        .status-text {
            font-size: 9px;
            font-weight: 700;
        }

        .status-success {
            color: #638125;
        }

        .status-failed {
            color: #b9483f;
        }

        .status-cancelled {
            color: #80664d;
        }

        .report-table tfoot td {
            padding: 7px;
            background: #eef4e6;
            font-weight: 800;
            color: #173c2a;
        }

        .report-total-label {
            text-align: right;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .report-total-value {
            text-align: right;
            white-space: nowrap;
            font-size: 10px;
        }

        .empty-row {
            padding: 24px !important;
            text-align: center;
            color: #7b8c61 !important;
            font-weight: 600;
        }

        .report-footer {
            margin-top: 11px;
            padding-top: 8px;
            border-top: 1px solid #dbe5cd;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 25px;
        }

        .footer-note {
            margin: 0;
            max-width: 700px;
            font-size: 8.5px;
            line-height: 1.4;
            color: #728066;
        }

        .footer-print {
            text-align: right;
            white-space: nowrap;
        }

        .footer-print-label {
            margin: 0;
            font-size: 8px;
            color: #7b8c61;
        }

        .footer-print-value {
            margin: 2px 0 0;
            font-size: 9px;
            font-weight: 700;
            color: #173c2a;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff;
            }

            .report-container {
                max-width: none;
                margin: 0;
                padding: 0;
            }

            .report-table thead {
                display: table-header-group;
            }

            .report-table tfoot {
                display: table-row-group;
            }

            .report-table tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .report-header {
                page-break-after: avoid;
            }

            .summary-table {
                page-break-after: avoid;
            }

            .section-heading {
                page-break-after: avoid;
            }
        }
    </style>
</head>

<body>
    @php
        $role = auth()->user()?->role;

        $reportIndexRoute = $role === 'pemilik'
            ? 'pemilik.reports.index'
            : 'admin.reports.index';

        $backUrl = route($reportIndexRoute, array_filter([
            'start_date' => $filters['start_date'] ?? null,
            'end_date' => $filters['end_date'] ?? null,
            'status' => $filters['status'] ?? null,
        ], fn ($value) => filled($value)));

        $statusLabels = [
            'berhasil' => 'Berhasil',
            'gagal' => 'Gagal',
            'dibatalkan' => 'Dibatalkan',
        ];

        $startDate = ! empty($filters['start_date'])
            ? \Illuminate\Support\Carbon::parse($filters['start_date'])->format('d/m/Y')
            : null;

        $endDate = ! empty($filters['end_date'])
            ? \Illuminate\Support\Carbon::parse($filters['end_date'])->format('d/m/Y')
            : null;

        if ($startDate && $endDate) {
            $periodLabel = $startDate . ' - ' . $endDate;
        } elseif ($startDate) {
            $periodLabel = 'Mulai ' . $startDate;
        } elseif ($endDate) {
            $periodLabel = 'Sampai ' . $endDate;
        } else {
            $periodLabel = 'Seluruh Periode';
        }

        $selectedStatus = ! empty($filters['status'])
            ? ($statusLabels[$filters['status']] ?? ucfirst($filters['status']))
            : 'Semua Status';
    @endphp

    <div class="toolbar no-print">
        <div class="toolbar-inner">
            <a
                href="{{ $backUrl }}"
                class="toolbar-button toolbar-button-secondary"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="15"
                    height="15"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m15 18-6-6 6-6"
                    />
                </svg>

                Kembali
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="toolbar-button toolbar-button-primary"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="15"
                    height="15"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 9V4h12v5M6 18H4.75A2.75 2.75 0 0 1 2 15.25v-3.5A2.75 2.75 0 0 1 4.75 9h14.5A2.75 2.75 0 0 1 22 11.75v3.5A2.75 2.75 0 0 1 19.25 18H18"
                    />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 14h12v7H6v-7Z"
                    />
                </svg>

                Cetak Laporan
            </button>
        </div>
    </div>

    <main class="report-container">
        <header class="report-header">
            <div class="report-brand">
                <img
                    src="{{ asset('images/logo/primagro-logo.png') }}"
                    alt="PT Primer Agro Lestari"
                    class="report-logo"
                >

                <div>
                    <h1 class="company-name">
                        PT Primer Agro Lestari
                    </h1>

                    <p class="report-title">
                        Laporan Penjualan
                    </p>
                </div>
            </div>

            <table class="report-meta">
                <tbody>
                    <tr>
                        <td>Periode</td>
                        <td>:</td>
                        <td>{{ $periodLabel }}</td>
                    </tr>

                    <tr>
                        <td>Status</td>
                        <td>:</td>
                        <td>{{ $selectedStatus }}</td>
                    </tr>

                    <tr>
                        <td>Dicetak</td>
                        <td>:</td>
                        <td>{{ now()->format('d/m/Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </header>

        <table class="summary-table">
            <tbody>
                <tr>
                    <td>
                        <div class="summary-item">
                            <span class="summary-label">
                                Total Transaksi
                            </span>

                            <span class="summary-value">
                                {{ number_format($summary['total_transactions']) }}
                            </span>
                        </div>
                    </td>

                    <td>
                        <div class="summary-item">
                            <span class="summary-label">
                                Berhasil
                            </span>

                            <span class="summary-value summary-success">
                                {{ number_format($summary['successful_transactions']) }}
                            </span>
                        </div>
                    </td>

                    <td>
                        <div class="summary-item">
                            <span class="summary-label">
                                Gagal
                            </span>

                            <span class="summary-value summary-failed">
                                {{ number_format($summary['failed_transactions']) }}
                            </span>
                        </div>
                    </td>

                    <td>
                        <div class="summary-item">
                            <span class="summary-label">
                                Dibatalkan
                            </span>

                            <span class="summary-value summary-cancelled">
                                {{ number_format($summary['cancelled_transactions']) }}
                            </span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="section-heading">
            <div>
                <h2 class="section-title">
                    Rincian Transaksi Penjualan
                </h2>

                <p class="section-description">
                    Data transaksi PT Primer Agro Lestari berdasarkan periode dan status yang dipilih.
                </p>
            </div>

            <p class="section-description">
                Jumlah Data: {{ number_format($summary['total_transactions']) }}
            </p>
        </div>

        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 4%;" class="text-center">
                        No.
                    </th>

                    <th style="width: 15%;">
                        No. Transaksi
                    </th>

                    <th style="width: 11%;">
                        Tanggal
                    </th>

                    <th style="width: 14%;">
                        No. Pesanan
                    </th>

                    <th style="width: 19%;">
                        Pelanggan
                    </th>

                    <th style="width: 15%;">
                        Pembayaran
                    </th>

                    <th style="width: 13%;" class="text-right">
                        Total
                    </th>

                    <th style="width: 9%;" class="text-center">
                        Status
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <div class="cell-primary">
                                {{ $transaction->transaction_number }}
                            </div>
                        </td>

                        <td>
                            <div class="cell-primary nowrap">
                                {{ \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                            </div>

                            <div class="cell-secondary">
                                {{ \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('H:i') }}
                            </div>
                        </td>

                        <td>
                            <div class="cell-primary">
                                {{ $transaction->order?->order_number ?? '-' }}
                            </div>
                        </td>

                        <td>
                            <div class="cell-primary">
                                {{ $transaction->order?->user?->name ?? '-' }}
                            </div>

                            <div class="cell-secondary">
                                {{ $transaction->order?->user?->email ?? '-' }}
                            </div>
                        </td>

                        <td>
                            <div class="cell-primary">
                                {{ $transaction->payment?->payment_method ?: '-' }}
                            </div>

                            <div class="cell-secondary">
                                {{ $transaction->payment?->payment_gateway ?: '-' }}
                            </div>
                        </td>

                        <td class="text-right nowrap">
                            <span class="cell-primary">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if ($transaction->status === 'berhasil')
                                <span class="status-text status-success">
                                    Berhasil
                                </span>
                            @elseif ($transaction->status === 'gagal')
                                <span class="status-text status-failed">
                                    Gagal
                                </span>
                            @elseif ($transaction->status === 'dibatalkan')
                                <span class="status-text status-cancelled">
                                    Dibatalkan
                                </span>
                            @else
                                <span class="status-text">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-row">
                            Data transaksi tidak tersedia untuk periode dan status yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>

            @if ($transactions->isNotEmpty())
                <tfoot>
                    <tr>
                        <td
                            colspan="6"
                            class="report-total-label"
                        >
                            Total Pendapatan Transaksi Berhasil
                        </td>

                        <td class="report-total-value">
                            Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}
                        </td>

                        <td></td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <footer class="report-footer">
            <p class="footer-note">
                Laporan ini dihasilkan secara otomatis berdasarkan data transaksi yang tercatat
                pada sistem PT Primer Agro Lestari. Total pendapatan dihitung hanya dari transaksi
                dengan status berhasil.
            </p>

            <div class="footer-print">
                <p class="footer-print-label">
                    Dicetak pada
                </p>

                <p class="footer-print-value">
                    {{ now()->format('d/m/Y H:i') }}
                </p>
            </div>
        </footer>
    </main>
</body>
</html>