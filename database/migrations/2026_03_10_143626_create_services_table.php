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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');        
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();        
            $table->decimal('amount',10,2);
            $table->decimal('paid_amount',10,2)->default(0);
            $table->decimal('balance',10,2)->default(0);            
            $table->date('due_date')->nullable();
            $table->date('service_date');            
            $table->text('description')->nullable();            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
