<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = $request->user()->categories()
            ->withCount(['transactions', 'budgets', 'reminders'])
            ->orderBy('name')
            ->get();

        return view('categories', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('categories')->where('user_id', $request->user()->id),
            ],
        ]);

        $request->user()->categories()->create($data);

        return back()->with('status', 'Categoría creada.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $category = $request->user()->categories()->findOrFail($id);
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('categories')->where('user_id', $request->user()->id)->ignore($category->id),
            ],
        ]);

        $category->update($data);

        return back()->with('status', 'Categoría actualizada.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $category = $request->user()->categories()->withCount([
            'transactions',
            'budgets',
            'reminders',
        ])->findOrFail($id);

        if ($category->transactions_count || $category->budgets_count || $category->reminders_count) {
            return back()->withErrors([
                'category' => 'No puedes eliminar una categoría que tenga movimientos, presupuestos o recordatorios.',
            ]);
        }

        $category->delete();

        return back()->with('status', 'Categoría eliminada.');
    }
}
