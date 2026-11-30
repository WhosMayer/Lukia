<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:'.(now()->year + 5)],
        ]);

        $year = (int) ($request->input('year') ?: now()->year);
        $transactions = $request->user()->transactions()
            ->with('category')
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();

        $months = collect(range(1, 12))->map(function (int $month) use ($transactions, $year) {
            $items = $transactions->filter(fn ($transaction) => (int) $transaction->date->month === $month);
            $income = (int) $items->where('type', 'income')->sum('amount_cents');
            $expense = (int) $items->where('type', 'expense')->sum('amount_cents');

            return [
                'number' => $month,
                'label' => Carbon::create($year, $month, 1)->locale('es')->translatedFormat('M'),
                'income' => $income,
                'expense' => $expense,
                'balance' => $income - $expense,
            ];
        });

        $categoryExpenses = $transactions->where('type', 'expense')
            ->groupBy('category_id')
            ->map(fn ($items) => [
                'name' => $items->first()->category->name,
                'total' => (int) $items->sum('amount_cents'),
            ])
            ->sortByDesc('total')
            ->values();

        $income = (int) $transactions->where('type', 'income')->sum('amount_cents');
        $expense = (int) $transactions->where('type', 'expense')->sum('amount_cents');
        $maxMonth = max(1, (int) $months->flatMap(fn ($month) => [$month['income'], $month['expense']])->max());
        $availableYears = $request->user()->transactions()
            ->pluck('date')
            ->map(fn ($date) => Carbon::parse($date)->year)
            ->push(now()->year)
            ->unique()
            ->sortDesc()
            ->values();

        return view('reports', compact(
            'year',
            'months',
            'categoryExpenses',
            'income',
            'expense',
            'maxMonth',
            'availableYears',
        ));
    }
}
