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
        Schema::create('warga', function (Blueprint $table) {
            $table->string('id_warga')->primary();
            $table->string('user_id')->nullable();
            $table->foreign('user_id')->references('id_user')->on('users')->nullOnDelete();

            // Data Diri Warga
            $table->string('nik', 16)->unique();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('kewarganegaraan', ['WNI', 'WNA'])->default('WNI');
            $table->string('pekerjaan');
            $table->string('binti')->nullable();
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu']);
            $table->text('alamat');
            $table->string('no_hp', 15)->nullable();
            $table->enum('status_pernikahan', ['jejaka', 'duda', 'beristri', 'perawan', 'janda']);
            $table->string('nama_istri_suami_terdahulu')->nullable();

            // Dokumen Berkas
            $table->string('foto_ktp')->nullable();
            $table->string('foto_akte_kelahiran')->nullable();
            $table->string('foto_keluarga')->nullable();
            $table->string('pas_foto')->nullable();

            // Data Orang Tua - Ayah
            $table->string('nama_ayah')->nullable();
            $table->string('nik_ayah', 16)->nullable();
            $table->string('tempat_lahir_ayah')->nullable();
            $table->date('tanggal_lahir_ayah')->nullable();
            $table->enum('kewarganegaraan_ayah', ['WNI', 'WNA'])->default('WNI')->nullable();
            $table->enum('agama_ayah', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu'])->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->text('alamat_ayah')->nullable();

            // Data Orang Tua - Ibu
            $table->string('nama_ibu')->nullable();
            $table->string('nik_ibu', 16)->nullable();
            $table->string('tempat_lahir_ibu')->nullable();
            $table->date('tanggal_lahir_ibu')->nullable();
            $table->enum('kewarganegaraan_ibu', ['WNI', 'WNA'])->default('WNI')->nullable();
            $table->enum('agama_ibu', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu'])->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->text('alamat_ibu')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warga');
    }
};
