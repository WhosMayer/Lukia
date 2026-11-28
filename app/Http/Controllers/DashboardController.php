<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        $month = $request->input('month') ?: now()->format('Y-m');
        $start = Carbon::createFromFormat('!Y-m', $month);
        $end = $start->copy()->endOfMonth();

        $query = Transaction::query()
            ->whereBelongsTo($request->user())
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

        $income = (int) (clone $query)->where('type', 'income')->sum('amount_cents');
        $expense = (int) (clone $query)->where('type', 'expense')->sum('amount_cents');

        $chartStart = $start->copy()->subMonths(5)->startOfMonth();
        $chartTransactions = Transaction::query()
            ->whereBelongsTo($request->user())
            ->whereBetween('date', [$chartStart->toDateString(), $end->toDateString()])
            ->get(['date', 'type', 'amount_cents'])
            ->groupBy(fn (Transaction $transaction) => $transaction->date->format('Y-m'));

        $monthlySeries = collect(range(5, 0))->map(function (int $monthsAgo) use ($start, $chartTransactions) {
            $date = $start->copy()->subMonths($monthsAgo);
            $items = $chartTransactions->get($date->format('Y-m'), collect());

            return [
                'key' => $date->format('Y-m'),
                'label' => ucfirst($date->locale('es')->translatedFormat('M')),
                'income' => (int) $items->where('type', 'income')->sum('amount_cents'),
                'expense' => (int) $items->where('type', 'expense')->sum('amount_cents'),
            ];
        });
        $monthlyMax = max(1, (int) $monthlySeries
            ->flatMap(fn (array $item) => [$item['income'], $item['expense']])
            ->max());
        $hasChartData = $monthlySeries->contains(fn (array $item) =>
            $item['income'] > 0 || $item['expense'] > 0
        );

        $expenseGroups = (clone $query)
            ->where('type', 'expense')
            ->with('category')
            ->get()
            ->groupBy('category_id');

        $categorySeries = $expenseGroups
            ->map(function ($items) use ($expense) {
                $total = (int) $items->sum('amount_cents');

                return [
                    'name' => $items->first()->category->name,
                    'total' => $total,
                    'share' => $expense > 0 ? (int) round(($total / $expense) * 100) : 0,
                ];
            })
            ->sortByDesc('total')
            ->take(6)
            ->values();

        $transactions = (clone $query)
            ->with('category')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = $request->user()
            ->categories()
            ->orderBy('name')
            ->get();

        $prefillReminder = null;
        if ($request->filled('reminder')) {
            $prefillReminder = $request->user()->reminders()
                ->whereNull('completed_at')
                ->findOrFail((int) $request->input('reminder'));
        }

        $upcomingReminders = $request->user()->reminders()
            ->with('category')
            ->whereNull('completed_at')
            ->orderBy('due_date')
            ->limit(4)
            ->get();
        $overdueReminders = $request->user()->reminders()
            ->whereNull('completed_at')
            ->whereDate('due_date', '<', today())
            ->count();

        $budgets = $request->user()->budgets()
            ->with('category')
            ->whereDate('month', $start->toDateString())
            ->get();
        $budgetLimit = (int) $budgets->sum('amount_cents');
        $budgetSpent = $budgets->isEmpty()
            ? 0
            : (int) (clone $query)
                ->where('type', 'expense')
                ->whereIn('category_id', $budgets->pluck('category_id'))
                ->sum('amount_cents');

        $budgetOverview = $budgets
            ->sortByDesc('amount_cents')
            ->take(3)
            ->map(function ($budget) use ($expenseGroups) {
                $spent = (int) $expenseGroups->get($budget->category_id, collect())->sum('amount_cents');

                return [
                    'name' => $budget->category->name,
                    'spent' => $spent,
                    'limit' => $budget->amount_cents,
                    'progress' => $budget->amount_cents > 0
                        ? min(100, (int) round(($spent / $budget->amount_cents) * 100))
                        : 0,
                ];
            })
            ->values();

        $goals = $request->user()->goals()->get();
        $activeGoals = $goals->where(fn ($goal) => $goal->saved_cents < $goal->target_cents)->count();
        $goalsSaved = (int) $goals->sum('saved_cents');
        $goalsTarget = (int) $goals->sum('target_cents');
        $featuredGoal = $goals
            ->sortBy(fn ($goal) => $goal->saved_cents >= $goal->target_cents ? 1 : 0)
            ->first();
        if ($featuredGoal) {
            $featuredGoal->setAttribute('progress', $featuredGoal->target_cents > 0
                ? min(100, (int) round(($featuredGoal->saved_cents / $featuredGoal->target_cents) * 100))
                : 0);
        }

        return view('panel', compact(
            'month',
            'income',
            'expense',
            'monthlySeries',
            'monthlyMax',
            'hasChartData',
            'categorySeries',
            'transactions',
            'categories',
            'prefillReminder',
            'upcomingReminders',
            'overdueReminders',
            'budgetLimit',
            'budgetSpent',
            'budgetOverview',
            'activeGoals',
            'goalsSaved',
            'goalsTarget',
            'featuredGoal',
        ));
    }
}
