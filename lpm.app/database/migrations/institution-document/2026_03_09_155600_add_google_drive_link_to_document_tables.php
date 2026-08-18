<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Daftar tabel yang akan ditambahkan kolom google_drive_link.
     */
    protected $tables = [
        'document_keputusan_rektor',
        'document_kurikulum_prodi',
        'document_laporan_banchmarking',
        'document_laporan_evaluasi_ppepp',
        'document_pedoman',
        'document_renop_uii_dalwa',
        'document_renstra_uii_dalwa',
        'document_siklus_ppepp',
        'document_sotk_uii_dalwa',
        'document_spmi',
        'document_statuta_uii_dalwa',
        'dokument_implementasi_spmi_pddikti',
        'sk_pendirian_prodi',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'google_drive_link')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('google_drive_link')->nullable()->after('path')->comment('Link file backup di Google Drive');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'google_drive_link')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('google_drive_link');
                });
            }
        }
    }
};
