<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $query = $this->filteredQuery($request, $filters);
        $income = (int) (clone $query)->where('type', 'income')->sum('amount_cents');
        $expense = (int) (clone $query)->where('type', 'expense')->sum('amount_cents');
        $transactions = $query->paginate(12)->withQueryString();
        $categories = $request->user()->categories()->orderBy('name')->get();

        return view('transactions', compact(
            'transactions',
            'categories',
            'filters',
            'income',
            'expense',
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $transactions = $this->filteredQuery($request, $filters)->get();
        $filename = 'lukia-movimientos-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($transactions) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Fecha', 'Tipo', 'Categoría', 'Descripción', 'Valor COP'], ';');

            foreach ($transactions as $transaction) {
                fputcsv($output, [
                    $transaction->date->format('Y-m-d'),
                    $transaction->type === 'income' ? 'Ingreso' : 'Gasto',
                    $transaction->category->name,
                    $transaction->description ?: '',
                    number_format($transaction->amount_cents / 100, 2, ',', '.'),
                ], ';');
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function create(Request $request): View
    {
        $categories = $request->user()->categories()->orderBy('name')->get();
        $prefillReminder = null;

        if ($request->filled('reminder')) {
            $prefillReminder = $request->user()->reminders()
                ->whereNull('completed_at')
                ->findOrFail((int) $request->input('reminder'));
        }

        return view('create', compact('categories', 'prefillReminder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $reminderId = $data['reminder_id'] ?? null;
        unset($data['reminder_id']);

        DB::transaction(function () use ($request, $data, $reminderId) {
            $request->user()->transactions()->create($data);

            if (! $reminderId) {
                return;
            }

            $reminder = $request->user()->reminders()
                ->whereNull('completed_at')
                ->lockForUpdate()
                ->findOrFail($reminderId);

            $reminder->update(['completed_at' => now()]);

            if ($reminder->frequency === 'monthly') {
                $request->user()->reminders()->create([
                    'category_id' => $reminder->category_id,
                    'title' => $reminder->title,
                    'type' => $reminder->type,
                    'amount_cents' => $reminder->amount_cents,
                    'due_date' => $reminder->due_date->copy()->addMonthNoOverflow(),
                    'frequency' => 'monthly',
                ]);
            }
        });

        return redirect()->route('dashboard', [
            'month' => substr((string) $request->string('date'), 0, 7),
        ])
            ->with('status', 'Movimiento registrado.');
    }

    public function edit(Request $request, int $id): View
    {
        $transaction = $this->ownedTransaction($request, $id);
        $categories = $request->user()->categories()->orderBy('name')->get();

        return view('edit', compact('transaction', 'categories'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $transaction = $this->ownedTransaction($request, $id);
        $transaction->update($this->validatedData($request));

        return redirect()->route('dashboard', [
            'month' => substr((string) $request->string('date'), 0, 7),
        ])
            ->with('status', 'Movimiento actualizado.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $this->ownedTransaction($request, $id)->delete();

        return back()->with('status', 'Movimiento eliminado.');
    }

    private function ownedTransaction(Request $request, int $id): Transaction
    {
        return $request->user()->transactions()->findOrFail($id);
    }

    /** @return array<string, mixed> */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(['income', 'expense'])],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
        ]);
    }

    /** @param array<string, mixed> $filters */
    private function filteredQuery(Request $request, array $filters): Builder|HasMany
    {
        return $request->user()->transactions()
            ->with('category')
            ->when($filters['q'] ?? null, function (Builder $query, string $search) {
                $query->where(function (Builder $inner) use ($search) {
                    $inner->where('description', 'like', '%'.$search.'%')
                        ->orWhereHas('category', fn (Builder $category) =>
                            $category->where('name', 'like', '%'.$search.'%')
                        );
                });
            })
            ->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('type', $type))
            ->when($filters['category_id'] ?? null, fn (Builder $query, int|string $category) => $query->where('category_id', $category))
            ->when($filters['date_from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn (Builder $query, string $date) => $query->whereDate('date', '<=', $date))
            ->latest('date')
            ->latest('id');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
            'amount' => ['required', 'regex:/^\d{1,9}(\.\d{1,2})?$/', 'numeric', 'min:0.01'],
            'date' => ['required', 'date_format:Y-m-d'],
            'description' => ['nullable', 'string', 'max:200'],
            'reminder_id' => [
                'nullable',
                'integer',
                Rule::exists('reminders', 'id')->where('user_id', $request->user()->id),
            ],
        ]);

        [$whole, $fraction] = array_pad(explode('.', (string) $data['amount']), 2, '');
        $data['amount_cents'] = ((int) $whole) * 100 + (int) str_pad($fraction, 2, '0');
        unset($data['amount']);

        return $data;
    }
}
