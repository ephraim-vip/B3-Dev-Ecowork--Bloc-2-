<?php

namespace App\Listeners;

use Database\Seeders\CategorySeeder;
use Illuminate\Auth\Events\Registered;

class CreateDefaultCategories
{
    public function handle(Registered $event): void
    {
        $user = $event->user;
        $defaultCategories = CategorySeeder::getDefaultCategories();

        foreach ($defaultCategories as $category) {
            $user->categories()->create($category);
        }
    }
}
