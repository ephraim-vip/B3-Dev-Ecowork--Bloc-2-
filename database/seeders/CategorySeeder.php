<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public static function getDefaultCategories(): array
    {
        return [
            ['name' => 'Alimentation', 'color' => '#22c55e', 'icon' => 'shopping-cart'],
            ['name' => 'Transport', 'color' => '#3b82f6', 'icon' => 'car'],
            ['name' => 'Logement', 'color' => '#f59e0b', 'icon' => 'home'],
            ['name' => 'Santé', 'color' => '#ef4444', 'icon' => 'heart'],
            ['name' => 'Loisirs', 'color' => '#8b5cf6', 'icon' => 'film'],
            ['name' => 'Shopping', 'color' => '#ec4899', 'icon' => 'shopping-bag'],
            ['name' => 'Factures', 'color' => '#06b6d4', 'icon' => 'file-text'],
            ['name' => 'Autres', 'color' => '#6b7280', 'icon' => 'more-horizontal'],
        ];
    }

    public function run(): void
    {
        //
    }
}
