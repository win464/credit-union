<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model {
    protected $fillable = ['account_id','branch_id','customer_id','staff_id','type','amount','reference','status'];

    public function account(){ return $this->belongsTo(Account::class); }
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function staff(){ return $this->belongsTo(Staff::class); }
}
