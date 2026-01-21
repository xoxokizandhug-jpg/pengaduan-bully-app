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
        // 1. Master Data Tables
        Schema::create('level', function (Blueprint $table) {
            $table->integer('id_level')->autoIncrement();
            $table->string('nama_level');
        });

        Schema::create('user', function (Blueprint $table) {
            $table->integer('id_user')->autoIncrement();
            $table->string('username');
            $table->string('password');
            $table->string('nama');
            $table->text('foto')->nullable();
            $table->integer('level'); // FK to level.id_level
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->integer('id_kelas')->autoIncrement();
            $table->string('nama_kelas');
        });

        Schema::create('jurusan', function (Blueprint $table) {
            $table->integer('id_jurusan')->autoIncrement();
            $table->string('nama_jurusan');
        });

        Schema::create('guru', function (Blueprint $table) {
            $table->integer('id_guru')->autoIncrement();
            $table->integer('id_user')->unique();
            $table->string('nik')->unique();
        });

        Schema::create('rombel', function (Blueprint $table) {
            $table->integer('id_rombel')->autoIncrement();
            $table->integer('id_guru')->nullable(); // Wali kelas
            $table->integer('id_kelas');
            $table->integer('id_jurusan');
            $table->string('nama_rombel');
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->integer('id_siswa')->autoIncrement();
            $table->integer('id_user')->unique();
            $table->integer('id_rombel')->nullable();
            $table->string('nis')->unique();
        });

        Schema::create('kesiswaan', function (Blueprint $table) {
            $table->integer('id_kesiswaan')->autoIncrement();
            $table->integer('id_user')->unique();
            $table->string('nik')->unique();
        });

        // 2. Transaction Tables
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->integer('id_pengaduan')->autoIncrement();
            $table->integer('id_siswa');
            $table->string('judul');
            $table->string('deskripsi');
            $table->string('status'); // menunggu persetujuan, disetujui walikelas, ditindak kesiswaan, selesai
            $table->date('tanggal');
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable(); // Laravel usually expects this, but user didn't ask. I'll add it for convenience or stick to created_at
        });

        Schema::create('bukti', function (Blueprint $table) {
            $table->integer('id_bukti')->autoIncrement();
            $table->integer('id_pengaduan');
            $table->integer('id_kesiswaan')->nullable(); // Uploaded by kesiswaan? Or user says "upload bukti opsional, dikasih bukti" in context of Kesiswaan response?
            $table->text('file');
            $table->string('deskripsi')->nullable();
            $table->dateTime('created_at')->nullable();
        });

        Schema::create('chat', function (Blueprint $table) {
            $table->integer('id_chat')->autoIncrement();
            $table->integer('id_pengaduan');
            $table->integer('id_user');
            $table->text('pesan');
            $table->dateTime('created_at')->nullable();
        });

        Schema::create('persetujuan_wali', function (Blueprint $table) {
            $table->integer('id_persetujuan')->autoIncrement();
            $table->integer('id_pengaduan');
            $table->integer('id_guru');
            $table->string('status');
            $table->string('catatan')->nullable();
            $table->date('tanggal');
        });

        // 3. System/Access Tables
        Schema::create('menu', function (Blueprint $table) {
            $table->integer('id_menu')->autoIncrement();
            $table->string('nama_menu');
            $table->text('url');
            $table->text('icon')->nullable();
            $table->integer('parent_id')->nullable()->default(null);
        });

        Schema::create('privileges', function (Blueprint $table) {
            $table->integer('id_privileges')->autoIncrement();
            $table->integer('id_level');
            $table->integer('id_menu');
        });

        Schema::create('log', function (Blueprint $table) {
            $table->integer('id_log')->autoIncrement();
            $table->integer('id_user');
            $table->text('activity');
            $table->string('ip_address', 50)->nullable();
            $table->dateTime('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log');
        Schema::dropIfExists('privileges');
        Schema::dropIfExists('menu');
        Schema::dropIfExists('persetujuan_wali');
        Schema::dropIfExists('chat');
        Schema::dropIfExists('bukti');
        Schema::dropIfExists('pengaduan');
        Schema::dropIfExists('kesiswaan');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('rombel');
        Schema::dropIfExists('guru');
        Schema::dropIfExists('jurusan');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('user');
        Schema::dropIfExists('level');
    }
};
