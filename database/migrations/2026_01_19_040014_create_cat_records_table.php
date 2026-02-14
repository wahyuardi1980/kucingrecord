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
        Schema::create('cat_records', function (Blueprint $table) {
            $table->id();
            $table->date('record_date');
            $table->string('nama_kucing');
            $table->enum('jenis_kelamin', ['Jantan','Betina']);
            $table->enum('cuaca', ['Panas','Panas Sedang','Berawan','Mendung','Hujan','Hujan Lebat']);
            $table->enum('waktu', ['Pagi','Siang','Sore','Malam','Dini Hari']);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cat_records');
    }
};
