<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);

        $month = $request->input('month') ?: now()->format('Y-m');
        $start = Carbon::createFromFormat('!Y-m', $month);
        $end = $start->copy()->endOfMonth();

        $spentByCategory = Transaction::query()
            ->whereBelongsTo($request->user())
            ->where('type', 'expense')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('category_id, SUM(amount_cents) AS total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $budgets = $request->user()->budgets()
            ->with('category')
            ->whereDate('month', $start->toDateString())
            ->get()
            ->sortBy(fn (Budget $budget) => $budget->category->name)
            ->values()
            ->map(function (Budget $budget) use ($spentByCategory) {
                $spent = (int) ($spentByCategory[$budget->category_id] ?? 0);
                $budget->setAttribute('spent_cents', $spent);
                $budget->setAttribute('remaining_cents', $budget->amount_cents - $spent);
                $budget->setAttribute('progress', $budget->amount_cents > 0
                    ? min(100, (int) round(($spent / $budget->amount_cents) * 100))
                    : 0);

                return $budget;
            });

        $categories = $request->user()->categories()->orderBy('name')->get();
        $totalBudget = (int) $budgets->sum('amount_cents');
        $totalSpent = (int) $budgets->sum('spent_cents');

        return view('budgets', compact(
            'month',
            'budgets',
            'categories',
            'totalBudget',
            'totalSpent',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
            'amount' => ['required', 'regex:/^\d{1,9}(\.\d{1,2})?$/', 'numeric', 'min:0.01'],
        ]);

        $month = $data['month'].'-01';
        $budget = $request->user()->budgets()
            ->where('category_id', (int) $data['category_id'])
            ->whereDate('month', $month)
            ->first();

        if ($budget) {
            $budget->update(['amount_cents' => $this->toCents($data['amount'])]);
        } else {
            $request->user()->budgets()->create([
                'category_id' => (int) $data['category_id'],
                'month' => $month,
                'amount_cents' => $this->toCents($data['amount']),
            ]);
        }

        return redirect()->route('budgets.index', ['month' => $data['month']])
            ->with('status', 'Presupuesto guardado.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $request->user()->budgets()->findOrFail($id)->delete();

        return back()->with('status', 'Presupuesto eliminado.');
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount), 2, '');

        return ((int) $whole) * 100 + (int) str_pad($fraction, 2, '0');
    }
}
