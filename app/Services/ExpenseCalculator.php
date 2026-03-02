<?php
namespace App\Services;
class ExpenseCalculator
{
public function total(array $expenses): float

{
return array_sum(array_column($expenses, 'amount'));
}
public function totalByCategory(array $expenses): array
{
$totals = [];
foreach ($expenses as $expense) {
$cat = $expense['category_id'];
$totals[$cat] = ($totals[$cat] ?? 0) + $expense['amount'];
}
return $totals;
}
public function average(array $expenses): float
{
if (empty($expenses)) return 0.0;
return $this->total($expenses) / count($expenses);
}
public function highest(array $expenses): ?array
{
if (empty($expenses)) return null;
return array_reduce($expenses, function ($carry, $expense) {
if ($carry === null || $expense['amount'] > $carry['amount']) {
return $expense;
}
return $carry;
});
}
}
