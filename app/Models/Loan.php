<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model {
    protected $fillable = ['branch_id','customer_id','principal_amount','interest_rate','total_payable','duration_months','status','approved_by','disbursed_by'];

    public function customer(){ return $this->belongsTo(Customer::class); }
    public function branch(){ return $this->belongsTo(Branch::class); }
    public function repayments(){ return $this->hasMany(LoanRepayment::class); }
    public function approver(){ return $this->belongsTo(Staff::class,'approved_by'); }
}
