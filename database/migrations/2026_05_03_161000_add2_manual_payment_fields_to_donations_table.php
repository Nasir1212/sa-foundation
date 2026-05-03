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
        Schema::table('donations', function (Blueprint $table) {
            // যদি কলামগুলো আগে না থাকে, তবে এগুলো অ্যাড হবে
             if (!Schema::hasColumn('donations', 'transaction_id')) {
            $table->text('transaction_id')->nullable();
        }
   

        if (!Schema::hasColumn('donations', 'payment_proof')) {
            $table->string('payment_proof')->nullable();
        }
        if (!Schema::hasColumn('donations', 'admin_note')) {
            $table->text('admin_note')->nullable();
        }
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
        $table->dropColumn(['sender_info', 'payment_proof', 'admin_note']);
    });
    }
};
