<?php

namespace Tests\Unit\Services;
use App\Services\ExpenseCalculator;
use PHPUnit\Framework\TestCase;
class ExpenseCalculatorTest extends TestCase
{
private ExpenseCalculator $calculator;
protected function setUp(): void
{
parent::setUp();
$this->calculator = new ExpenseCalculator();
}
public function test_total_with_empty_list_returns_zero(): void
{
$this->assertEquals(0.0, $this->calculator->total([]));
}
public function test_total_sums_all_amounts(): void
{
$expenses = [
['amount' => 25.00],
['amount' => 30.50],

['amount' => 14.50],
];
$this->assertEquals(70.00, $this->calculator->total($expenses));
}
public function test_total_by_category(): void
{
$expenses = [
['amount' => 25_000.00, 'category_id' => 'alimentation'],
['amount' => 15_000.00, 'category_id' => 'transport'],
['amount' => 30_000.00, 'category_id' => 'alimentation'],
['amount' => 10_000.00, 'category_id' => 'loisirs'],
];
$result = $this->calculator->totalByCategory($expenses);
$this->assertEquals(55_000.00, $result['alimentation']);
$this->assertEquals(15_000.00, $result['transport']);
$this->assertEquals(10_000.00, $result['loisirs']);
}
public function test_average_returns_correct_value(): void
{
$expenses = [
['amount' => 20_000.00],
['amount' => 40_000.00],
['amount' => 60_000.00],
];
$this->assertEquals(40_000.00, $this->calculator->average($expenses));
}
public function test_average_of_empty_list_returns_zero(): void
{
$this->assertEquals(0.0, $this->calculator->average([]));
}
public function test_highest_expense(): void
{
$expenses = [
['amount' => 20.00, 'title' => 'Café'],
['amount' => 85.00, 'title' => 'Plein essence'],
['amount' => 45.00, 'title' => 'Restaurant'],
];
$highest = $this->calculator->highest($expenses);
$this->assertEquals('Plein essence', $highest['title']);
$this->assertEquals(85.00, $highest['amount']);
}
public function test_highest_of_empty_list_returns_null(): void
{
$this->assertNull($this->calculator->highest([]));
}
}
