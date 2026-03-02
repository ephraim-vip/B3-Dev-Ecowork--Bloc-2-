<?php

namespace Tests\Unit;

use Tests\TestCase; // ✅ Corrigé
use App\Models\Expense;

class MontantDepensePositiveTest extends TestCase // ✅ Corrigé
{
    public function test_example(): void
    {
        $expense = new Expense(['amount' => 3000]);
        $this->assertGreaterThan(100, $expense->amount);
    }
}
