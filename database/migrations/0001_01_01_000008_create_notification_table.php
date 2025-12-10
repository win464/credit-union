<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->cascadeOnDelete();
            $table->enum('channel',['sms','email'])->default('sms');
            $table->text('message');
            $table->enum('status',['pending','sent','failed'])->default('pending');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('notifications');
    }
};
