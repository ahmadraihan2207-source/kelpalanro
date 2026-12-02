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
        Schema::table('warga', function (Blueprint $table): void {
            $table->string('status_verifikasi', 30)->default('belum_lengkap')->after('status_pernikahan');
            $table->timestamp('biodata_lengkap_at')->nullable()->after('status_verifikasi');
            $table->timestamp('verified_at')->nullable()->after('biodata_lengkap_at');
            $table->string('verified_by', 64)->nullable()->after('verified_at');
            $table->text('catatan_verifikasi')->nullable()->after('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warga', function (Blueprint $table): void {
            $table->dropColumn([
                'status_verifikasi',
                'biodata_lengkap_at',
                'verified_at',
                'verified_by',
                'catatan_verifikasi',
            ]);
        });
    }
};
