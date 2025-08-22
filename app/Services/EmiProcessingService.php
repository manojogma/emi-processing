<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmiProcessingService
{
    public function createEmiDetailsTable()
    {
        DB::statement("DROP TABLE IF EXISTS emi_details");

        $minDate = DB::table('loan_details')->min('first_payment_date');
        $maxDate = DB::table('loan_details')->max('last_payment_date');

        $start = Carbon::parse($minDate)->startOfMonth();
        $end   = Carbon::parse($maxDate)->endOfMonth();

        $columns = [];
        while ($start <= $end) {
            $col = $start->format('Y_M');
            $columns[] = "`$col` DECIMAL(10,2) DEFAULT 0";
            $start->addMonth();
        }

        $sql = "CREATE TABLE emi_details (
            clientid INT,
            " . implode(',', $columns) . "
        )";

        DB::statement($sql);
    }

    public function processLoanDetails()
    {
        $loans = DB::table('loan_details')->get();

        foreach ($loans as $loan) {
            $emi       = round($loan->loan_amount / $loan->num_of_payment, 2);
            $remaining = $loan->loan_amount;

            $first = Carbon::parse($loan->first_payment_date)->startOfMonth();
            $current = $first->copy();

            $months = [];
            for ($i = 1; $i <= $loan->num_of_payment; $i++) {
                $col = $current->format('Y_M');

                if ($i == $loan->num_of_payment) {
                    $value = $remaining; 
                } else {
                    $value = $emi;
                }

                $months[$col] = $value;
                $remaining -= $value;

                $current->addMonth();
            }

            $columns = array_merge(['clientid'], array_keys($months));
            $values  = array_merge([$loan->clientId], array_values($months));

            $colString = implode(',', array_map(fn($c) => "`$c`", $columns));
            $valString = implode(',', array_map(fn($v) => is_numeric($v) ? $v : "'$v'", $values));

            $sql = "INSERT INTO emi_details ($colString) VALUES ($valString)";
            DB::statement($sql);
        }
    }
}
