<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tr_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice', 255)->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('is_member')->default(false);
            $table->foreignId('member_id')->nullable()->constrained('tr_members')->nullOnDelete();
            $table->string('telephone')->nullable();
            $table->string('customer_name')->nullable();
            $table->unsignedInteger('payment_amount')->default(0);
            $table->unsignedInteger('change_amount')->default(0);
            $table->unsignedInteger('subtotal')->default(0);
            $table->boolean('is_point')->default(false);
            $table->unsignedInteger('point')->nullable()->default(0);
            $table->unsignedInteger('total')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tr_transactions');
    }
};
