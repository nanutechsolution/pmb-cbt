<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesertas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('no_peserta')->unique();
            $table->string('no_hp')->nullable();
            $table->string('prodi_1')->nullable();
            $table->string('prodi_2')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('kategori_soals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('sub_kategori_soals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('kategori_soal_id')->constrained('kategori_soals')->cascadeOnDelete();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('bank_soals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('sub_kategori_soal_id')->constrained('sub_kategori_soals')->cascadeOnDelete();
            $table->longText('pertanyaan');
            $table->enum('tipe_soal', ['pg', 'essay'])->default('pg');
            $table->integer('tingkat_kesulitan')->default(1);
            $table->timestamps();
        });

        Schema::create('pilihan_jawabans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('bank_soal_id')->constrained('bank_soals')->cascadeOnDelete();
            $table->longText('teks_pilihan');
            $table->boolean('is_benar')->default(false);
            $table->integer('poin')->default(0);
            $table->timestamps();
        });

        Schema::create('paket_ujians', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_paket');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('paket_ujian_soals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('paket_ujian_id')->constrained('paket_ujians')->cascadeOnDelete();
            $table->foreignUuid('bank_soal_id')->constrained('bank_soals')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('jadwal_ujians', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('paket_ujian_id')->constrained('paket_ujians')->cascadeOnDelete();
            $table->string('nama_jadwal');
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->integer('durasi'); // dalam menit
            $table->string('pin')->nullable();
            $table->timestamps();
        });

        Schema::create('jadwal_ujian_pesertas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('jadwal_ujian_id')->constrained('jadwal_ujians')->cascadeOnDelete();
            $table->foreignUuid('peserta_id')->constrained('pesertas')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('ujian_sesis', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('jadwal_ujian_id')->constrained('jadwal_ujians')->cascadeOnDelete();
            $table->foreignUuid('peserta_id')->constrained('pesertas')->cascadeOnDelete();
            $table->dateTime('waktu_mulai')->nullable();
            $table->dateTime('waktu_selesai')->nullable();
            $table->enum('status', ['berjalan', 'selesai', 'pelanggaran'])->default('berjalan');
            $table->integer('sisa_waktu')->nullable(); // dalam detik
            $table->timestamps();
        });

        Schema::create('jawaban_pesertas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ujian_sesi_id')->constrained('ujian_sesis')->cascadeOnDelete();
            $table->foreignUuid('bank_soal_id')->constrained('bank_soals')->cascadeOnDelete();
            $table->foreignUuid('pilihan_jawaban_id')->nullable()->constrained('pilihan_jawabans')->cascadeOnDelete();
            $table->longText('jawaban_essay')->nullable();
            $table->boolean('ragu_ragu')->default(false);
            $table->timestamps();
        });

        Schema::create('hasil_ujians', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ujian_sesi_id')->constrained('ujian_sesis')->cascadeOnDelete();
            $table->decimal('total_nilai', 8, 2)->default(0);
            $table->enum('status_lulus', ['lulus', 'tidak'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_ujians');
        Schema::dropIfExists('jawaban_pesertas');
        Schema::dropIfExists('ujian_sesis');
        Schema::dropIfExists('jadwal_ujian_pesertas');
        Schema::dropIfExists('jadwal_ujians');
        Schema::dropIfExists('paket_ujian_soals');
        Schema::dropIfExists('paket_ujians');
        Schema::dropIfExists('pilihan_jawabans');
        Schema::dropIfExists('bank_soals');
        Schema::dropIfExists('sub_kategori_soals');
        Schema::dropIfExists('kategori_soals');
        Schema::dropIfExists('pesertas');
    }
};