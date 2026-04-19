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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('service_id')->constrained()->onDelete('cascade');
        
        // Berat/Jumlah diisi Admin nanti saat barang diterima fisik
        // Saat customer booking, ini mungkin masih 0 atau estimasi
        $table->float('weight')->nullable(); 
        $table->decimal('total_price', 12, 2)->nullable();
        
        // Status booking
        $table->enum('status', ['booking', 'received', 'processing', 'completed', 'canceled'])->default('booking');
        
        // Status pembayaran
        $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
