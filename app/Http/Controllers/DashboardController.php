<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now();

        // Total des dépenses du mois actuel
        $currentMonthTotal = Expense::where('user_id', $user->id)
            ->whereYear('date', $now->year)
            ->whereMonth('date', $now->month)
            ->sum('amount');

        // Total des dépenses du mois précédent
        $previousMonth = $now->copy()->subMonth();
        $previousMonthTotal = Expense::where('user_id', $user->id)
            ->whereYear('date', $previousMonth->year)
            ->whereMonth('date', $previousMonth->month)
            ->sum('amount');

        // Calcul de la variation en pourcentage
        $percentageChange = 0;
        if ($previousMonthTotal > 0) {
            $percentageChange = (($currentMonthTotal - $previousMonthTotal) / $previousMonthTotal) * 100;
        }

        // Dépenses par catégorie pour le mois actuel (pour le graphique camembert)
        $expensesByCategory = Expense::where('user_id', $user->id)
            ->whereYear('date', $now->year)
            ->whereMonth('date', $now->month)
            ->with('category')
            ->get()
            ->groupBy('category_id')
            ->map(function ($expenses) {
                return [
                    'name' => $expenses->first()->category->name,
                    'color' => $expenses->first()->category->color,
                    'total' => $expenses->sum('amount'),
                ];
            })
            ->values();

        // Dépenses des 6 derniers mois (pour le graphique en barres)
        $monthlyExpenses = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $total = Expense::where('user_id', $user->id)
                ->whereYear('date', $month->year)
                ->whereMonth('date', $month->month)
                ->sum('amount');

            $monthlyExpenses->push([
                'month' => $month->translatedFormat('M Y'),
                'total' => $total,
            ]);
        }

        // Dernières dépenses
        $recentExpenses = Expense::where('user_id', $user->id)
            ->with('category')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'currentMonthTotal',
            'previousMonthTotal',
            'percentageChange',
            'expensesByCategory',
            'monthlyExpenses',
            'recentExpenses'
        ));
    }
}
