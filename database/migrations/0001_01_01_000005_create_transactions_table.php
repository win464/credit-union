<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->cascadeOnDelete();
            $table->enum('type',['deposit','withdrawal','fee','interest','loan_disbursement','loan_repayment','transfer'])->index();
            $table->decimal('amount', 18, 2);
            $table->string('reference')->nullable()->index();
            $table->enum('status',['pending','completed','failed','reversed'])->default('completed');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('transactions');
    }
};
