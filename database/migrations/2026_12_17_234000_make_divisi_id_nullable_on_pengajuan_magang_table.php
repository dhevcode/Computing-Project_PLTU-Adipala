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
        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->dropForeign('fk_pengajuan_divisi');
        });

        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->unsignedBigInteger('divisi_id')->nullable()->change();
        });

        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->foreign(['divisi_id'], 'fk_pengajuan_divisi')
                ->references(['id_divisi'])
                ->on('divisi')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->dropForeign('fk_pengajuan_divisi');
        });

        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->unsignedBigInteger('divisi_id')->nullable(false)->change();
        });

        Schema::table('pengajuan_magang', function (Blueprint $table) {
            $table->foreign(['divisi_id'], 'fk_pengajuan_divisi')
                ->references(['id_divisi'])
                ->on('divisi')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }
};
