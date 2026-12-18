<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->increments('id_pengguna');
            $table->string('nama_lengkap', 100);
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->string('no_whatsapp', 20);
            $table->string('email', 100)->unique();
            $table->text('alamat')->nullable();
            $table->string('peran', 20)->default('Pelanggan');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('jenis_alat', function (Blueprint $table) {
            $table->increments('id_jenis_alat');
            $table->string('nama_jenis', 100);
            $table->text('deskripsi')->nullable();
            $table->decimal('tarif_per_hari', 12, 2);
            $table->integer('stok')->default(0);
        });

        Schema::create('detail_alat', function (Blueprint $table) {
            $table->increments('id_detail_alat');
            $table->unsignedInteger('id_jenis_alat');
            $table->string('nama_detail', 100);
            $table->string('nilai', 255);
            $table->foreign('id_jenis_alat')->references('id_jenis_alat')->on('jenis_alat')->cascadeOnDelete();
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->unsignedInteger('id_pengguna');
            $table->dateTime('tanggal_mulai');
            $table->dateTime('tanggal_selesai');
            $table->decimal('total_sewa', 12, 2);
            $table->decimal('nominal_dp', 12, 2);
            $table->string('status', 30);
            $table->dateTime('batas_pembayaran')->nullable();
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna');
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->increments('id_detail_pesanan');
            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_jenis_alat');
            $table->integer('jumlah');
            $table->decimal('harga_sewa', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->string('kondisi_kembali', 30)->nullable();
            $table->integer('jumlah_bermasalah')->default(0);
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
            $table->foreign('id_jenis_alat')->references('id_jenis_alat')->on('jenis_alat');
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_pesanan');
            $table->string('jenis', 20);
            $table->string('metode', 30);
            $table->decimal('jumlah', 12, 2);
            $table->string('status', 20);
            $table->string('id_transaksi_midtrans', 100)->nullable();
            $table->dateTime('waktu_bayar')->nullable();
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
        });

        Schema::create('jaminan', function (Blueprint $table) {
            $table->increments('id_jaminan');
            $table->unsignedInteger('id_pesanan')->unique();
            $table->string('jenis_identitas', 30);
            $table->string('nomor_identitas', 50);
            $table->string('status_pengembalian', 20)->default('Ditahan');
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
        });

        Schema::create('pengembalian', function (Blueprint $table) {
            $table->increments('id_pengembalian');
            $table->unsignedInteger('id_pesanan')->unique();
            $table->dateTime('tanggal_kembali');
            $table->text('catatan')->nullable();
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
        });

        Schema::create('denda', function (Blueprint $table) {
            $table->increments('id_denda');
            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_detail_pesanan')->nullable();
            $table->string('jenis', 30);
            $table->decimal('nominal', 12, 2);
            $table->text('keterangan')->nullable();
            $table->string('metode_bayar', 30)->nullable();
            $table->string('status', 20);
            $table->string('id_transaksi_midtrans', 100)->nullable();
            $table->dateTime('waktu_bayar')->nullable();
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
            $table->foreign('id_detail_pesanan')->references('id_detail_pesanan')->on('detail_pesanan')->nullOnDelete();
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->increments('id_notifikasi');
            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_penerima');
            $table->string('jenis', 30);
            $table->text('pesan');
            $table->string('status_kirim', 20);
            $table->dateTime('waktu_kirim')->nullable();
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
            $table->foreign('id_penerima')->references('id_pengguna')->on('pengguna');
        });

        Schema::create('pengaturan_pengingat', function (Blueprint $table) {
            $table->increments('id_pengaturan');
            $table->integer('durasi_jam')->default(3);
        });

        DB::table('pengaturan_pengingat')->insert(['durasi_jam' => 3]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_pengingat');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('denda');
        Schema::dropIfExists('pengembalian');
        Schema::dropIfExists('jaminan');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('detail_alat');
        Schema::dropIfExists('jenis_alat');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('pengguna');
    }
};