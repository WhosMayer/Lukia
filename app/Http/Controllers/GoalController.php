<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GoalController extends Controller
{
    public function index(Request $request): View
    {
        $goals = $request->user()->goals()
            ->orderByRaw('target_date IS NULL')
            ->orderBy('target_date')
            ->orderByDesc('id')
            ->get()
            ->map(function ($goal) {
                $goal->setAttribute('remaining_cents', max(0, $goal->target_cents - $goal->saved_cents));
                $goal->setAttribute('progress', $goal->target_cents > 0
                    ? min(100, (int) round(($goal->saved_cents / $goal->target_cents) * 100))
                    : 0);

                return $goal;
            });

        $totalTarget = (int) $goals->sum('target_cents');
        $totalSaved = (int) $goals->sum('saved_cents');

        return view('goals', compact('goals', 'totalTarget', 'totalSaved'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'target_amount' => ['required', 'regex:/^\d{1,9}(\.\d{1,2})?$/', 'numeric', 'min:0.01'],
            'initial_amount' => ['nullable', 'regex:/^\d{1,9}(\.\d{1,2})?$/', 'numeric', 'min:0'],
            'target_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $request->user()->goals()->create([
            'name' => $data['name'],
            'target_cents' => $this->toCents($data['target_amount']),
            'saved_cents' => $this->toCents($data['initial_amount'] ?? '0'),
            'target_date' => ($data['target_date'] ?? null) ?: null,
        ]);

        return redirect()->route('goals.index')->with('status', 'Meta creada.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $goal = $request->user()->goals()->findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'target_amount' => ['required', 'regex:/^\d{1,9}(\.\d{1,2})?$/', 'numeric', 'min:0.01'],
            'target_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $goal->update([
            'name' => $data['name'],
            'target_cents' => $this->toCents($data['target_amount']),
            'target_date' => ($data['target_date'] ?? null) ?: null,
        ]);

        return back()->with('status', 'Meta actualizada.');
    }

    public function contribute(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'contribution' => ['required', 'regex:/^\d{1,9}(\.\d{1,2})?$/', 'numeric', 'min:0.01'],
        ]);

        DB::transaction(function () use ($request, $id, $data) {
            $goal = $request->user()->goals()->lockForUpdate()->findOrFail($id);
            $goal->increment('saved_cents', $this->toCents($data['contribution']));
        });

        return back()->with('status', 'Aporte agregado a la meta.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $request->user()->goals()->findOrFail($id)->delete();

        return back()->with('status', 'Meta eliminada.');
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount), 2, '');

        return ((int) $whole) * 100 + (int) str_pad($fraction, 2, '0');
    }
}
