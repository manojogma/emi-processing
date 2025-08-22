<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoanDetail;
use Illuminate\Support\Facades\DB;
use App\Services\EmiProcessingService;

class LoanDetailController extends Controller
{
    public function index()
    {
        $loans = LoanDetail::all();
        return view('loan_details.index', compact('loans')); 
    }

    public function processPage()
    {
        return view('loan_details.process');
    }

   public function processData(EmiProcessingService $emiService)
    {
        $emiService->createEmiDetailsTable();

        $emiService->processLoanDetails();

        $emiData = DB::table('emi_details')->get();

        return view('loan_details.result', compact('emiData'));
    }
}
