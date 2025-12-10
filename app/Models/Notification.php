<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model {
    protected $fillable = ['customer_id','channel','message','status'];
    public function customer(){ return $this->belongsTo(Customer::class); }
}
