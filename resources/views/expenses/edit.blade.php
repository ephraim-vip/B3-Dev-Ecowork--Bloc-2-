<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier la dépense') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('expenses.update', $expense) }}">
                        @csrf
                        @method('PUT')

                        <!-- Catégorie -->
                        <div class="mb-4">
                            <label for="category_id"
                                class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                            <select name="category_id" id="category_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('category_id') border-red-500 @enderror"
                                required>
                                <option value="">Sélectionner une catégorie</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $expense->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Montant -->
                        <div class="mb-4">
                            <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Montant
                                (Fcfa)</label>
                            <input type="number" step="0.01" min="0.01" name="amount" id="amount"
                                value="{{ old('amount', $expense->amount) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('amount') border-red-500 @enderror"
                                required>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description"
                                class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <input type="text" name="description" id="description"
                                value="{{ old('description', $expense->description) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-500 @enderror"
                                required>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date -->
                        <div class="mb-4">
                            <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                            <input type="date" name="date" id="date"
                                value="{{ old('date', $expense->date->format('Y-m-d')) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('date') border-red-500 @enderror"
                                required>
                            @error('date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Récurrence -->
                        <div class="mb-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_recurring" id="is_recurring" value="1"
                                    {{ old('is_recurring', $expense->is_recurring) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    onchange="toggleRecurringFrequency()">
                                <label for="is_recurring" class="ml-2 text-sm font-medium text-gray-700">Dépense
                                    récurrente</label>
                            </div>
                        </div>

                        <!-- Fréquence -->
                        <div id="frequencyDiv"
                            class="mb-6 {{ old('is_recurring', $expense->is_recurring) ? '' : 'hidden' }}">
                            <label for="recurring_frequency"
                                class="block text-sm font-medium text-gray-700 mb-1">Fréquence</label>
                            <select name="recurring_frequency" id="recurring_frequency"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="daily"
                                    {{ old('recurring_frequency', $expense->recurring_frequency) == 'daily' ? 'selected' : '' }}>
                                    Quotidien</option>
                                <option value="weekly"
                                    {{ old('recurring_frequency', $expense->recurring_frequency) == 'weekly' ? 'selected' : '' }}>
                                    Hebdomadaire</option>
                                <option value="monthly"
                                    {{ old('recurring_frequency', $expense->recurring_frequency) == 'monthly' ? 'selected' : '' }}>
                                    Mensuel</option>
                            </select>
                        </div>

                        <!-- Boutons -->
                        <div class="flex justify-end gap-4">
                            <a href="{{ route('expenses.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Annuler
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function toggleRecurringFrequency() {
                const isRecurring = document.getElementById('is_recurring').checked;
                const frequencyDiv = document.getElementById('frequencyDiv');
                if (isRecurring) {
                    frequencyDiv.classList.remove('hidden');
                } else {
                    frequencyDiv.classList.add('hidden');
                }
            }
        </script>
    @endpush
</x-app-layout>
