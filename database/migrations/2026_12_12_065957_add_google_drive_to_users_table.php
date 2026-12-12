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
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_drive_email')->nullable()->after('foto_profil');
            $table->text('google_drive_access_token')->nullable()->after('google_drive_email');
            $table->text('google_drive_refresh_token')->nullable()->after('google_drive_access_token');
            $table->timestamp('google_drive_token_expires_at')->nullable()->after('google_drive_refresh_token');
            $table->string('google_drive_folder_id')->nullable()->after('google_drive_token_expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'google_drive_email',
                'google_drive_access_token',
                'google_drive_refresh_token',
                'google_drive_token_expires_at',
                'google_drive_folder_id',
            ]);
        });
    }
};
