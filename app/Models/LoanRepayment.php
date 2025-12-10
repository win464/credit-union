<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LoanRepayment extends Model {
    protected $fillable = ['loan_id','amount','paid_on','collected_by'];

    public function loan(){ return $this->belongsTo(Loan::class); }
    public function collector(){ return $this->belongsTo(Staff::class,'collected_by'); }
}
