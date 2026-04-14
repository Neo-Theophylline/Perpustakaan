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
        // Tambah soft delete ke users dan books
        Schema::table('users', fn(Blueprint $table) => $table->softDeletes());
        Schema::table('books', fn(Blueprint $table) => $table->softDeletes());

        // Ubah tabel borrowings agar tidak menghapus data saat user/book dihapus
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['book_id']);

            // Sekarang menggunakan restrict agar data user/book tidak bisa dihapus jika ada peminjaman aktif
            // ATAU tetap biarkan ada tapi relasi tidak putus karena data induk hanya di "soft delete"
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('book_id')->references('id')->on('books');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('library_tables', function (Blueprint $table) {
            //
        });
    }
};
