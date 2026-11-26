<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReminderController extends Controller
{
    public function index(Request $request): View
    {
        $pending = $request->user()->reminders()
            ->with('category')
            ->whereNull('completed_at')
            ->orderBy('due_date')
            ->orderBy('id')
            ->get();

        $completed = $request->user()->reminders()
            ->with('category')
            ->whereNotNull('completed_at')
            ->orderByDesc('completed_at')
            ->limit(8)
            ->get();

        $categories = $request->user()->categories()->orderBy('name')->get();
        $overdueCount = $pending->where('due_date', '<', today())->count();
        $weekCount = $pending->filter(fn ($reminder) =>
            $reminder->due_date->between(today(), today()->addDays(7))
        )->count();

        return view('reminders', compact(
            'pending',
            'completed',
            'categories',
            'overdueCount',
            'weekCount',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
            'amount' => ['required', 'regex:/^\d{1,9}(\.\d{1,2})?$/', 'numeric', 'min:0.01'],
            'due_date' => ['required', 'date_format:Y-m-d'],
            'frequency' => ['required', Rule::in(['once', 'monthly'])],
        ]);

        $request->user()->reminders()->create([
            'title' => $data['title'],
            'type' => $data['type'],
            'category_id' => (int) $data['category_id'],
            'amount_cents' => $this->toCents($data['amount']),
            'due_date' => $data['due_date'],
            'frequency' => $data['frequency'],
        ]);

        return redirect()->route('reminders.index')->with('status', 'Recordatorio creado.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $request->user()->reminders()->findOrFail($id)->delete();

        return back()->with('status', 'Recordatorio eliminado.');
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount), 2, '');

        return ((int) $whole) * 100 + (int) str_pad($fraction, 2, '0');
    }
}
