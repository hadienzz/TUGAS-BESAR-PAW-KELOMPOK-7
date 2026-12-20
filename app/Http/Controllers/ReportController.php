<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
            'q' => ['nullable', 'string', 'max:100'],
            'method' => ['nullable', 'in:'.implode(',', array_keys(Payment::METHODS))],
            'sort' => ['nullable', 'in:newest,oldest,amount_asc,amount_desc'],
        ]);
    }

    private function getPaymentQuery(array $range)
    {
        return Payment::query()
            ->whereDate('paid_on', '>=', $range['from'])
            ->whereDate('paid_on', '<=', $range['to'])
            ->when($range['q'] ?? null, fn ($query, $search) => $query->where(fn ($filter) => $filter->where('package_name', 'like', "%{$search}%")->orWhereHas('member', fn ($members) => $members->where('name', 'like', "%{$search}%"))))
            ->when($range['method'] ?? null, fn ($query, $method) => $query->where('method', $method));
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
                ->orderBy(in_array($range['sort'] ?? '', ['amount_asc', 'amount_desc'], true) ? 'amount' : 'paid_on', in_array($range['sort'] ?? '', ['oldest', 'amount_asc'], true) ? 'asc' : 'desc')
                ->orderByDesc('id')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $range = $this->getRange($request);

        $query = $this->getPaymentQuery($range);
        $payments = (clone $query)
            ->with(['member', 'user'])
            ->orderBy(in_array($range['sort'] ?? '', ['amount_asc', 'amount_desc'], true) ? 'amount' : 'paid_on', in_array($range['sort'] ?? '', ['oldest', 'amount_asc'], true) ? 'asc' : 'desc')
            ->orderByDesc('id');
        $summary = (clone $query)
            ->selectRaw('COUNT(*) AS transaction_count, COALESCE(SUM(amount), 0) AS income')
            ->first();

        $filename = 'laporan-pendapatan-'.
            $range['from'].'-sampai-'.$range['to'].'.csv';

        return response()->streamDownload(function () use ($payments, $range, $summary) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            $from = Carbon::parse($range['from'])
                ->locale('id')
                ->translatedFormat('j M Y');
            $to = Carbon::parse($range['to'])
                ->locale('id')
                ->translatedFormat('j M Y');

            fputcsv($handle, ['Laporan Pendapatan - Metamorgana Fitness'], ';');
            fputcsv($handle, ["Periode: {$from} s/d {$to}"], ';');
            fwrite($handle, "\n");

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
                    $payment->paid_on->locale('id')->translatedFormat('j M Y'),
                    $payment->member?->name ?? '-',
                    $payment->package_name,
                    'Rp'.number_format($payment->amount, 0, ',', '.'),
                    Payment::METHODS[$payment->method] ?? $payment->method,
                    $payment->user?->name ?? '-',
                ], ';');
            }

            fwrite($handle, "\n");
            fputcsv($handle, [
                'Total Pendapatan',
                'Rp'.number_format((int) $summary->income, 0, ',', '.'),
                '',
                'Jumlah Transaksi',
                number_format((int) $summary->transaction_count, 0, ',', '.'),
            ], ';');

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
