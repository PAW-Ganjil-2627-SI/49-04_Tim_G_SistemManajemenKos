
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kos')) {
            Schema::create('kos', function (Blueprint $table) {
                $table->increments('id');
                $table->string('tipe_kamar', 50);
                $table->string('ukuran_kamar', 50);
                $table->integer('harga');
                $table->text('fasilitas')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Tabel kos tidak dihapus agar data kamar tetap aman.
    }
};
