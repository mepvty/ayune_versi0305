<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('tipe', ['bank', 'ewallet'])->default('bank');
            $table->string('provider');            // BCA, BRI, GoPay, OVO, dst
            $table->string('nomor_rekening');       // nomor rekening / no. HP e-wallet
            $table->string('nama_pemilik');         // nama sesuai rekening
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        Schema::create('seller_withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('bank_account_id')->constrained('seller_bank_accounts')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->enum('status', ['pending', 'diproses', 'selesai', 'ditolak'])->default('pending');
            $table->string('catatan')->nullable();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_withdrawals');
        Schema::dropIfExists('seller_bank_accounts');
    }
};