<?php
namespace App\Console;

use Illuminate\Bus\Queueable;

protected function schedule(Schedule $schedule)
{
    $schedule->call(function () {
        $budgets = \App\Models\Budget::all();
        foreach ($budgets as $budget) {
            $spent = \App\Models\Transaction::where('user_id', $budget->user_id)
                ->where('type', 'expense')
                ->where('description', 'like', '%' . $budget->category . '%') // Asumsikan kategori di description
                ->sum('amount');
            $budget->update(['spent_amount' => $spent]);
            if ($spent >= $budget->limit_amount * 0.8) {
                $budget->user->notify(new \App\Notifications\BudgetAlert($budget));
            }
        }
    })->daily();
}