<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller {
    public function sendToCustomer(Request $r, $customerId){
        // create notification record, dispatch job to actually send via gateway
    }
}
