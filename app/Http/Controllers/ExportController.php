<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function exportCsv(Request $request): StreamedResponse
    {
        $user = Auth::user();
        $query = Expense::where('user_id', $user->id)->with('category');

        // Appliquer les mêmes filtres que dans ExpenseController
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

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        $expenses = $query->orderBy('date', 'desc')->get();

        $filename = 'depenses_' . Carbon::now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($expenses) {
            $file = fopen('php://output', 'w');

            // BOM pour UTF-8 (pour Excel)
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // En-têtes
            fputcsv($file, ['Date', 'Catégorie', 'Description', 'Montant', 'Récurrent', 'Fréquence'], ';');

            // Données
            foreach ($expenses as $expense) {
                fputcsv($file, [
                    $expense->date->format('d/m/Y'),
                    $expense->category->name,
                    $expense->description,
                    number_format($expense->amount, 0, ',', ' '),
                    $expense->is_recurring ? 'Oui' : 'Non',
                    $expense->recurring_frequency ?? '-',
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
