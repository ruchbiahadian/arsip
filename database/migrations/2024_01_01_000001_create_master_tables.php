<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kode_fungsi', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique();
            $table->string('nama', 100);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('kode_sub_fungsi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kode_fungsi_id')->constrained('kode_fungsi')->onDelete('restrict');
            $table->string('kode', 10)->unique();
            $table->string('nama', 150);
            $table->text('cakupan_arsip')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('kode_cabang', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique();
            $table->string('nama', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('unit_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kode_cabang_id')->constrained('kode_cabang')->onDelete('restrict');
            $table->string('kode', 20)->unique();
            $table->string('nama', 100);
            $table->boolean('is_aktif')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('jra_master', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kode_sub_fungsi_id')->constrained('kode_sub_fungsi')->onDelete('restrict');
            $table->unsignedTinyInteger('retensi_aktif')->comment('dalam tahun');
            $table->unsignedTinyInteger('retensi_inaktif')->comment('dalam tahun');
            $table->enum('nasib_akhir', ['M', 'P', 'DK'])->comment('M=Musnah P=Permanen DK=Dinilai Kembali');
            $table->text('keterangan')->nullable();
            $table->string('dasar_hukum', 255)->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tingkat_kerahasiaan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique();
            $table->string('nama', 50);
            $table->text('deskripsi')->nullable();
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('lokasi_penyimpanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kode_cabang_id')->constrained('kode_cabang');
            $table->enum('tipe', ['kabinet', 'rak', 'box', 'ruangan', 'digital'])->default('kabinet');
            $table->string('kode_lokasi', 30)->unique();
            $table->string('nama', 100);
            $table->unsignedSmallInteger('kapasitas')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_penyimpanan');
        Schema::dropIfExists('tingkat_kerahasiaan');
        Schema::dropIfExists('jra_master');
        Schema::dropIfExists('unit_kerja');
        Schema::dropIfExists('kode_cabang');
        Schema::dropIfExists('kode_sub_fungsi');
        Schema::dropIfExists('kode_fungsi');
    }
};
