
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTanamanDetailTable extends Migration
{
    public function up()
    {
        Schema::create('tanaman_detail', function (Blueprint $table) {
            $table->increments('id_tanaman');

            // Relasi dengan tabel tanaman_kategori
            $table->unsignedInteger('id_kategori');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tanaman_detail');
    }
}
