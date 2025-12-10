<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class ReportController extends Controller {
    public function branchSummary(Request $r, $branchId){ /* aggregates for branch */ }
    public function nationalSummary(){ /* totals across branches */ }
}
