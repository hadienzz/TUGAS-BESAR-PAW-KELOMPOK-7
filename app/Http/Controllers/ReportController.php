<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $request->mergeIfMissing([
            'from' => today()->startOfMonth()->toDateString(),
            'to' => today()->toDateString(),
        ]);
        $range = $request->validate([
            'from' => ['required', 'date_format:Y-m-d'],
            'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);
        $query = Payment::query()->whereDate('paid_on', '>=', $range['from'])
            ->whereDate('paid_on', '<=', $range['to']);
        $totals = (clone $query)->selectRaw('method, COUNT(*) AS transaction_count, SUM(amount) AS income')
            ->groupBy('method')->get();

        return view('reports.index', [
            'range' => $range,
            'totals' => $totals->keyBy('method'),
            'income' => $totals->sum('income'),
            'transactionCount' => $totals->sum('transaction_count'),
            'payments' => $query->with(['member', 'user'])->orderByDesc('paid_on')->orderByDesc('id')
                ->paginate(20)->withQueryString(),
        ]);
    }
}
