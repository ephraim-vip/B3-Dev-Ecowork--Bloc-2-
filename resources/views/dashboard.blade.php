<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-3">
                <!-- Total du mois -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500">Dépenses ce mois</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900">
                            {{ number_format($currentMonthTotal, 0, ',', ' ') }} Fcfa
                        </div>
                    </div>
                </div>

                <!-- Mois précédent -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500">Mois précédent</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900">
                            {{ number_format($previousMonthTotal, 0, ',', ' ') }} Fcfa
                        </div>
                    </div>
                </div>

                <!-- Variation -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-sm font-medium text-gray-500">Variation</div>
                        <div
                            class="mt-2 text-3xl font-bold {{ $percentageChange >= 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $percentageChange >= 0 ? '+' : '' }}{{ number_format($percentageChange, 1, ',', ' ') }}%
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphiques -->
            <div class="grid grid-cols-1 gap-6 mb-8 lg:grid-cols-2">
                <!-- Graphique en camembert -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900">Dépenses par catégorie</h3>
                        <div class="relative" style="height: 300px;">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Graphique en barres -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900">Évolution sur 6 mois</h3>
                        <div class="relative" style="height: 300px;">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dernières dépenses -->
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Dernières dépenses</h3>
                        <a href="{{ route('expenses.index') }}"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                            Voir tout
                        </a>
                    </div>
                    @if ($recentExpenses->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                            Date</th>
                                        <th
                                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                            Catégorie</th>
                                        <th
                                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                            Description</th>
                                        <th
                                            class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">
                                            Montant</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($recentExpenses as $expense)
                                        <tr>
                                            <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                                {{ $expense->date->format('d/m/Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                                    style="background-color: {{ $expense->category->color }}20; color: {{ $expense->category->color }}">
                                                    {{ $expense->category->name }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                                                {{ $expense->description }}
                                            </td>
                                            <td
                                                class="px-6 py-4 text-sm font-medium text-right text-gray-900 whitespace-nowrap">
                                                {{ number_format($expense->amount, 0, ',', ' ') }} Fcfa
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="py-8 text-center text-gray-500">Aucune dépense enregistrée.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Données pour le graphique camembert
            const pieData = @json($expensesByCategory);
            const pieCtx = document.getElementById('pieChart').getContext('2d');

            if (pieData.length > 0) {
                new Chart(pieCtx, {
                    type: 'doughnut',
                    data: {
                        labels: pieData.map(item => item.name),
                        datasets: [{
                            data: pieData.map(item => item.total),
                            backgroundColor: pieData.map(item => item.color),
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            } else {
                pieCtx.font = '16px sans-serif';
                pieCtx.fillStyle = '#9ca3af';
                pieCtx.textAlign = 'center';
                pieCtx.fillText('Aucune donnée disponible', pieCtx.canvas.width / 2, pieCtx.canvas.height / 2);
            }

            // Données pour le graphique en barres
            const barData = @json($monthlyExpenses);
            const barCtx = document.getElementById('barChart').getContext('2d');

            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: barData.map(item => item.month),
                    datasets: [{
                        label: 'Dépenses (Fcfa)',
                        data: barData.map(item => item.total),
                        backgroundColor: '#6366f1',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString('fr-FR') + ' Fcfa';
                                }
                            }
                        }
                    }
                }
            });
        </script>
    @endpush
</x-app-layout>
