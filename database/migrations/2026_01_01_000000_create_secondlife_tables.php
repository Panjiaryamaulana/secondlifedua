<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // roles
        Schema::create('roles', function (Blueprint $table) {
            $table->increments('id_role');
            $table->string('nama_role', 50)->unique();
        });

        // users
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->unsignedInteger('id_penjual')->nullable();
            $table->string('nama', 150);
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->string('no_hp', 20)->nullable();
            $table->string('lokasi', 200)->nullable();
            $table->string('foto_ktm', 255)->nullable();
            $table->text('catatan_admin')->nullable();
            $table->enum('status_akun', ['aktif','menunggu','ditolak'])->default('aktif');
            $table->timestamp('created_at')->useCurrent();
        });

        // user_roles
        Schema::create('user_roles', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_role');
            $table->unique(['id_user','id_role']);
            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_role')->references('id_role')->on('roles')->cascadeOnDelete()->cascadeOnUpdate();
        });

        // kategori
        Schema::create('kategori', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori', 100)->unique();
        });

        // produk
        Schema::create('produk', function (Blueprint $table) {
            $table->increments('id_produk');
            $table->unsignedInteger('id_penjual');
            $table->unsignedInteger('id_kategori');
            $table->string('nama_produk', 200);
            $table->text('deskripsi')->nullable();
            $table->bigInteger('harga')->default(0);
            $table->enum('kondisi', ['Baru','Bekas'])->default('Bekas');
            $table->enum('status', ['tersedia','habis','dihapus'])->default('tersedia');
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->cascadeOnUpdate();
            $table->index('id_penjual');
            $table->index('status');
        });

        // produk_foto
        Schema::create('produk_foto', function (Blueprint $table) {
            $table->increments('id_foto');
            $table->unsignedInteger('id_produk');
            $table->string('foto', 255);
            $table->foreign('id_produk')->references('id_produk')->on('produk')->cascadeOnDelete()->cascadeOnUpdate();
        });

        // transaksi
        Schema::create('transaksi', function (Blueprint $table) {
            $table->increments('id_transaksi');
            $table->unsignedInteger('id_pembeli');
            $table->unsignedInteger('id_penjual');
            $table->bigInteger('total_harga')->default(0);
            $table->enum('status', ['menunggu_konfirmasi','dikonfirmasi','selesai','dibatalkan','diproses'])->default('menunggu_konfirmasi');
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('id_pembeli')->references('id_user')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->index('id_penjual');
            $table->index('status');
        });

        // detail_transaksi
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_transaksi');
            $table->unsignedInteger('id_produk');
            $table->integer('qty')->default(1);
            $table->bigInteger('harga_satuan')->default(0);
            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_produk')->references('id_produk')->on('produk')->cascadeOnUpdate();
        });

        // jadwal_cod
        Schema::create('jadwal_cod', function (Blueprint $table) {
            $table->increments('id_jadwal');
            $table->unsignedInteger('id_transaksi')->unique();
            $table->date('tanggal');
            $table->string('hari', 20);
            $table->time('waktu');
            $table->string('lokasi_cod', 255);
            $table->text('catatan')->nullable();
            $table->enum('status_penjual', ['menunggu','disetujui','ditolak'])->default('menunggu');
            $table->text('alasan_tolak')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->cascadeOnDelete()->cascadeOnUpdate();
        });

        // chat
        Schema::create('chat', function (Blueprint $table) {
            $table->increments('id_chat');
            $table->unsignedInteger('id_transaksi');
            $table->unsignedInteger('id_pengirim');
            $table->text('pesan');
            $table->boolean('dibaca')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_pengirim')->references('id_user')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
        });

        // review
        Schema::create('review', function (Blueprint $table) {
            $table->increments('id_review');
            $table->unsignedInteger('id_produk');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_penjual');
            $table->tinyInteger('rating')->default(5);
            $table->text('komentar');
            $table->text('balasan_penjual')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['id_user','id_produk']);
            $table->foreign('id_produk')->references('id_produk')->on('produk')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
        });

        // request_kategori
        Schema::create('request_kategori', function (Blueprint $table) {
            $table->increments('id_request');
            $table->unsignedInteger('id_user');
            $table->string('nama_usulan', 100);
            $table->text('alasan')->nullable();
            $table->enum('status', ['menunggu','disetujui','ditolak'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->unsignedInteger('id_kategori')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_kategori');
        Schema::dropIfExists('review');
        Schema::dropIfExists('chat');
        Schema::dropIfExists('jadwal_cod');
        Schema::dropIfExists('detail_transaksi');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('produk_foto');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};
