<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambahkan kolom role pada tabel users (executive | admin)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('executive')->after('email');
            }
        });

        // 2. Tabel Dimensi Rumah Sakit
        Schema::create('dim_rumah_sakits', function (Blueprint $table) {
            $table->string('provider_id', 20)->primary();
            $table->string('provider_name');
            $table->string('provider_street_address')->nullable();
            $table->string('provider_city', 100)->index();
            $table->string('provider_state', 10)->default('NY');
            $table->string('provider_zip_code', 20)->nullable();
            $table->string('hrr_description')->nullable()->index();
            $table->timestamps();
        });

        // 3. Tabel Dimensi Diagnosis (Dilengkapi keterangan Bahasa Indonesia)
        Schema::create('dim_diagnoses', function (Blueprint $table) {
            $table->string('kode_drg', 10)->primary();
            $table->string('name_diagnosis');
            $table->text('keterangan_indonesia')->nullable();
            $table->timestamps();
        });

        // 4. Tabel Fakta Pelayanan Rawat Inap
        Schema::create('fact_pelayanan_inpatients', function (Blueprint $table) {
            $table->id();
            $table->string('provider_id', 20);
            $table->string('kode_drg', 10);
            $table->integer('total_discharges');
            $table->decimal('average_covered_charges', 15, 2);
            $table->decimal('average_total_payments', 15, 2);
            $table->decimal('average_medicare_payments', 15, 2);
            $table->decimal('total_tagihan_rs', 18, 2);
            $table->decimal('total_pembayaran_aktual', 18, 2);
            $table->decimal('selisih_tagihan', 18, 2);
            $table->timestamps();

            $table->foreign('provider_id')
                  ->references('provider_id')
                  ->on('dim_rumah_sakits')
                  ->onDelete('cascade');

            $table->foreign('kode_drg')
                  ->references('kode_drg')
                  ->on('dim_diagnoses')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fact_pelayanan_inpatients');
        Schema::dropIfExists('dim_diagnoses');
        Schema::dropIfExists('dim_rumah_sakits');
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};