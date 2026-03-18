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
        Schema::table('sales', function (Blueprint $table) {
    
            $table->unsignedBigInteger('customer_id')->nullable()->after('product_id');
    
            $table->decimal('paid_amount',10,2)->default(0)->after('total');
            $table->decimal('balance',10,2)->default(0)->after('paid_amount');
    
            $table->date('due_date')->nullable()->after('sales_date');
    
            $table->foreign('customer_id')
                  ->references('id')
                  ->on('customers')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            //
        });
    }
};
