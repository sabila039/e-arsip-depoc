<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('arsip_files')) {
            Schema::create('arsip_files', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('arsip_id');
                $table->enum('jenis', ['dokumen', 'foto', 'video'])->default('dokumen');
                $table->string('nama_file');
                $table->string('nama_asli')->nullable();
                $table->string('mime')->nullable();
                $table->unsignedBigInteger('ukuran')->default(0);
                $table->timestamps();

                $table->foreign('arsip_id')->references('id')->on('arsips')->cascadeOnDelete();
            });
        }

        Schema::table('arsips', function (Blueprint $table) {
            if (!Schema::hasColumn('arsips', 'nama_file_import')) {
                $table->string('nama_file_import')->nullable();
            }
            if (!Schema::hasColumn('arsips', 'status_sikd')) {
                $table->enum('status_sikd', ['belum', 'sudah'])->default('belum');
                $table->string('nomor_sikd')->nullable();
                $table->string('link_sikd')->nullable();
                $table->date('tgl_sikd')->nullable();
            }
            if (!Schema::hasColumn('arsips', 'status_verifikasi')) {
                $table->enum('status_verifikasi', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu');
                $table->unsignedBigInteger('diverifikasi_oleh')->nullable();
                $table->timestamp('diverifikasi_at')->nullable();
                $table->text('catatan_verifikasi')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_files');
        Schema::table('arsips', function (Blueprint $table) {
            $table->dropColumn([
                'nama_file_import', 'status_sikd', 'nomor_sikd', 'link_sikd', 'tgl_sikd',
                'status_verifikasi', 'diverifikasi_oleh', 'diverifikasi_at', 'catatan_verifikasi',
            ]);
        });
    }
};