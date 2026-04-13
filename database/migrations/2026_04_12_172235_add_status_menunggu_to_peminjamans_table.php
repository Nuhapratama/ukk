<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah enum status dengan menambahkan nilai 'menunggu'
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'dipinjam', 'dikembalikan', 'terlambat', 'hilang', 'ditolak'])
                ->default('menunggu')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat', 'hilang'])
                ->default('dipinjam')
                ->change();
        });
    }
};
