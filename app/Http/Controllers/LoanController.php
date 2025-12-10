<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Loan;

class LoanController extends Controller {
    public function apply(Request $r){ /* customer applies, creates loan with pending */ }
    public function index(Request $r){ /* staff: branch or national listing */ }
    public function approve(Request $r, Loan $loan){ /* role checks: loan_officer limited, manager full */ }
    public function disburse(Request $r, Loan $loan){ /* create loan_disbursement transaction */ }
}
