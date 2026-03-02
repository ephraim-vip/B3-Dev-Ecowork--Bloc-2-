<?php


namespace Tests\Unit\Models;
use App\Models\Expense;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class ExpenseModelTest extends TestCase
{
use RefreshDatabase;
public function test_this_month_scope_filters_correctly(): void
{
$user = User::factory()->create();

// Dépense de ce mois
Expense::factory()->for($user)->create([
'date' => now(),
'amount' => 50.00,
]);
// Dépense du mois dernier
Expense::factory()->for($user)->create([
'date' => now()->subMonth(),
'amount' => 30.00,
]);
$thisMonth = Expense::thisMonth()->get();
$this->assertCount(1, $thisMonth);
$this->assertEquals(50.00, $thisMonth->first()->amount);
}
public function test_by_category_scope(): void
{
$user = User::factory()->create();
Expense::factory()->for($user)->count(3)->create([
'category_id' => 'alimentation'
]);
Expense::factory()->for($user)->count(2)->create([
'category_id' => 'transport'
]);
$this->assertCount(3, Expense::byCategory('alimentation')->get());
$this->assertCount(2, Expense::byCategory('transport')->get());
}
public function test_formatted_amount_accessor(): void
{
$expense = new Expense(['amount' => 1234.50]);
// L'accessor retourne "1 234,50 €"
$this->assertStringContainsString('1', $expense->formatted_amount);
$this->assertStringContainsString('Fcfa', $expense->formatted_amount);
}
public function test_expense_belongs_to_user(): void
{
$user = User::factory()->create();
$expense = Expense::factory()->for($user)->create();
$this->assertInstanceOf(User::class, $expense->user);
$this->assertEquals($user->id, $expense->user->id);
}
}
