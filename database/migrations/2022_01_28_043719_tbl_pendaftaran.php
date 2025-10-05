<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('id_pendaftaran', 50);
            $table->string('nama_santri', 200);
            $table->string('tempat_lahir', 200);
            $table->date('tanggal_lahir');
            $table->string('nama_ortu', 200);
            $table->string('email', 100);
            $table->string('no_hp', 50);
            $table->string('jk', 10);
            $table->string('alamat', 200);
            $table->text('harapan')->nullable();
            $table->string('kelas', 50);
            $table->string('status', 20)->nullable();
            $table->string('active', 1)->default('1');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pendaftaran');
    }
};
