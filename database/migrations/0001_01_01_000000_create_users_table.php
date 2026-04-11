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
            // Relasi ke User & Buku
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('book_id')->constrained('books')->onDelete('cascade');

            $table->date('borrow_date'); // Tanggal Pinjam
            $table->date('return_date'); // Jatuh Tempo (7 hari kemudian)
            $table->date('actual_return_date')->nullable(); // Tanggal dikembalikan asli

            $table->enum('status', ['pending', 'borrowed', 'returned', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }




    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
