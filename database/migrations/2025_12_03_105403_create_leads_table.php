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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Creator/Owner of lead
            $table->string('lead_name');
            $table->text('lead_description')->nullable();
            
            // Customer Information (Nasabah)
            $table->string('customer_name');
            $table->text('customer_address')->nullable();
            
            // Address details with LOV
            $table->foreignId('province_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('regency_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('district_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('village_id')->nullable()->constrained()->onDelete('set null');
            $table->string('postal_code', 10)->nullable();
            
            // Product Information
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            
            // Status
            $table->enum('status', ['new', 'contacted', 'unqualified', 'in_progress', 'converted', 'closed'])->default('new');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
