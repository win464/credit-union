<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone')->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->string('national_id')->nullable()->index();
            $table->text('address')->nullable();
            $table->date('dob')->nullable();
            $table->string('password')->nullable(); // if customers will login
            $table->string('account_number')->unique()->nullable();
            $table->enum('status',['active','dormant','closed'])->default('active');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('customers');
    }
};
