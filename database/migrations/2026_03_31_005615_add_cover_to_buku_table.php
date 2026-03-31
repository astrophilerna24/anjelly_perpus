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
        Schema::table('buku', function (Blueprint $table) {
            // Kita tambah kolom Cover setelah kolom Penerbit
            // nullable() artinya boleh kosong kalau bukunya belum ada foto
            $table->string('Cover')->nullable()->after('Penerbit'); 
        });
    }

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('buku', function (Blueprint $table) {
        $table->dropColumn('Cover');
    });
}
};
