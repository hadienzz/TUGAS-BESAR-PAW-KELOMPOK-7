<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function getRange(Request $request): array
    {
        $request->mergeIfMissing([
            'from' => today()->startOfMonth()->toDateString(),
            'to' => today()->toDateString(),
        ]);

        return $request->validate([
            'from' => ['required', 'date_format:Y-m-d'],
            'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);
    }

    private function getPaymentQuery(array $range)
    {
        return Payment::query()
            ->whereDate('paid_on', '>=', $range['from'])
            ->whereDate('paid_on', '<=', $range['to']);
    }

    public function __invoke(Request $request): View
    {
        $range = $this->getRange($request);
        $query = $this->getPaymentQuery($range);

        $totals = (clone $query)
            ->selectRaw('method, COUNT(*) AS transaction_count, SUM(amount) AS income')
            ->groupBy('method')
            ->get();

        return view('reports.index', [
            'range' => $range,
            'totals' => $totals->keyBy('method'),
            'income' => $totals->sum('income'),
            'transactionCount' => $totals->sum('transaction_count'),
            'payments' => $query->with(['member', 'user'])
                ->orderByDesc('paid_on')
                ->orderByDesc('id')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $range = $this->getRange($request);

        $payments = $this->getPaymentQuery($range)
            ->with(['member', 'user'])
            ->orderByDesc('paid_on')
            ->orderByDesc('id');

        $filename = 'laporan-pendapatan-' .
            $range['from'] . '-sampai-' . $range['to'] . '.csv';

        return response()->streamDownload(function () use ($payments) {
            $handle = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            // Header CSV
            fputcsv($handle, [
                'ID Transaksi',
                'Tanggal Pembayaran',
                'Nama Member',
                'Paket Membership',
                'Jumlah Pembayaran',
                'Metode Pembayaran',
                'Petugas',
            ], ';');

            // Isi data transaksi
            foreach ($payments->cursor() as $payment) {
                fputcsv($handle, [
                    $payment->id,
                    $payment->paid_on,
                    $payment->member?->name ?? '-',
                    $payment->package_name,
                    $payment->amount,
                    Payment::METHODS[$payment->method] ?? $payment->method,
                    $payment->user?->name ?? '-',
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
