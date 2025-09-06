<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEbookTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ebook', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->integer('tahun_terbit');
            $table->string('penerbit');
            $table->string('pengarang')->nullable();
            $table->string('gambar')->nullable();
            $table->string('file_path'); // Kolom untuk menyimpan path file PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ebook');
    }
}
