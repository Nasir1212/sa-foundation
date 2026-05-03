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
        Schema::create('donations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
        $table->string('donation_type'); 
        $table->string('recurring_interval')->nullable();
        $table->decimal('amount', 15, 2);
        $table->string('currency', 10)->default('USD');
        $table->boolean('cover_fee')->default(false);
        $table->string('donation_fund');
        $table->string('donation_area');
        $table->text('message')->nullable();
        $table->string('payment_method');
        $table->string('status')->default('pending');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
