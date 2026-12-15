<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('menus')->truncate();
        DB::statement("ALTER TABLE menus MODIFY kategori ENUM('Ayam', 'Sapi', 'Seafood', 'Spesial') NOT NULL");
    }

    public function down(): void
    {
        DB::table('menus')->truncate();
        DB::statement("ALTER TABLE menus MODIFY kategori ENUM('Ramen', 'Donburi', 'Side Dish', 'Minuman') NOT NULL");
    }
};