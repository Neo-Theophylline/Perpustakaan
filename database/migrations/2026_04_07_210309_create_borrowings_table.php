<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('borrowings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('book_id')->constrained()->onDelete('cascade');
        $table->date('borrow_date')->nullable(); // Diisi saat disetujui
        $table->date('return_date')->nullable(); // Diisi saat disetujui
        $table->date('actual_return_date')->nullable();
        $table->integer('fine')->default(0);
        $table->string('proof_payment')->nullable(); // Foto bukti denda
        
        // Status baru
        $table->enum('status', ['pending', 'dipinjam', 'ditolak', 'menunggu_verifikasi', 'dikembalikan'])->default('pending');
        $table->timestamps();
    });
}




    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
