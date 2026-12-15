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
    Schema::create('menus', function (Blueprint $table) {
        $table->id('id_menu'); 
        $table->string('gambar')->nullable();
        $table->string('nama_menu');
        $table->enum('kategori', ['Ramen', 'Donburi', 'Side Dish', 'Minuman']);
        $table->unsignedInteger('harga');
        $table->text('deskripsi');
        $table->unsignedTinyInteger('level_pedas')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
