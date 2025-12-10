<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Account extends Model {
    protected $fillable = ['customer_id','branch_id','balance','account_type','status'];

    public function customer(){ return $this->belongsTo(Customer::class); }
    public function branch(){ return $this->belongsTo(Branch::class); }
    public function transactions(){ return $this->hasMany(Transaction::class); }
}
