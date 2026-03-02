<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Expense::where('user_id', $user->id)->with('category');

        // Filtre par période
        if ($request->filled('period')) {
            $now = Carbon::now();
            switch ($request->period) {
                case 'today':
                    $query->whereDate('date', $now->toDateString());
                    break;
                case 'week':
                    $query->whereBetween('date', [$now->startOfWeek(), $now->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereYear('date', $now->year)->whereMonth('date', $now->month);
                    break;
                case 'year':
                    $query->whereYear('date', $now->year);
                    break;
                case 'custom':
                    if ($request->filled('start_date')) {
                        $query->whereDate('date', '>=', $request->start_date);
                    }
                    if ($request->filled('end_date')) {
                        $query->whereDate('date', '<=', $request->end_date);
                    }
                    break;
            }
        }

        // Filtre par catégorie
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Recherche par description
        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        $expenses = $query->orderBy('date', 'desc')->orderBy('created_at', 'desc')->paginate(15);
        $categories = $user->categories;

        // Calcul du total filtré
        $totalFiltered = $query->sum('amount');

        return view('expenses.index', compact('expenses', 'categories', 'totalFiltered'));
    }

    public function create()
    {
        $categories = Auth::user()->categories;
        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:255',
            'date' => 'required|date',
            'is_recurring' => 'boolean',
            'recurring_frequency' => 'nullable|in:daily,weekly,monthly',
        ]);

        // Vérifier que la catégorie appartient à l'utilisateur
        $category = Category::where('id', $validated['category_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated['user_id'] = Auth::id();
        $validated['is_recurring'] = $request->has('is_recurring');

        Expense::create($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Dépense créée avec succès.');
    }

    public function edit(Expense $expense)
    {
        $this->authorize('update', $expense);
        $categories = Auth::user()->categories;
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorize('update', $expense);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:255',
            'date' => 'required|date',
            'is_recurring' => 'boolean',
            'recurring_frequency' => 'nullable|in:daily,weekly,monthly',
        ]);

        // Vérifier que la catégorie appartient à l'utilisateur
        $category = Category::where('id', $validated['category_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated['is_recurring'] = $request->has('is_recurring');

        if (!$validated['is_recurring']) {
            $validated['recurring_frequency'] = null;
        }

        $expense->update($validated);

        return redirect()->route('expenses.index')
            ->with('success', 'Dépense mise à jour avec succès.');
    }

    public function destroy(Expense $expense)
    {
        $this->authorize('delete', $expense);
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Dépense supprimée avec succès.');
    }
}
