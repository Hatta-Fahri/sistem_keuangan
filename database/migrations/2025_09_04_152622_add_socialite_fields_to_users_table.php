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
        // Konten migrasi ini dikosongkan karena fitur login dengan Google/SSO
        // tidak akan digunakan sesuai permintaan.
        // Cukup menggunakan migrasi default 'create_users_table' untuk login biasa.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak ada yang perlu di-rollback karena metode up() kosong.
    }
};

