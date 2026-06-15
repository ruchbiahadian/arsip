<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ── ARSIP (register induk) ─────────────────────────────────
        Schema::create('arsip', function (Blueprint $table) {
            $table->id();
            $table->string('kode_arsip', 50)->unique()->comment('KF.KS.KC-YYYY-NNN atau NoRegister');
            $table->foreignId('kode_sub_fungsi_id')->nullable()->constrained('kode_sub_fungsi');
            $table->foreignId('kode_cabang_id')->constrained('kode_cabang');
            $table->foreignId('unit_kerja_id')->constrained('unit_kerja');
            $table->foreignId('jra_master_id')->nullable()->constrained('jra_master');
            $table->foreignId('tingkat_kerahasiaan_id')->constrained('tingkat_kerahasiaan');
            $table->string('judul', 255);
            $table->text('deskripsi')->nullable();
            $table->year('tahun_arsip');
            $table->unsignedSmallInteger('nomor_urut')->nullable();
            $table->boolean('is_pembiayaan')->default(false)->comment('true = gunakan No Register');
            $table->string('no_register', 30)->nullable();
            $table->string('no_kontrak', 50)->nullable();
            $table->string('no_cif', 30)->nullable();
            $table->string('nama_nasabah', 100)->nullable();
            $table->date('tanggal_dibuat');
            $table->date('tanggal_mulai_retensi')->nullable();
            $table->date('akhir_retensi_aktif')->nullable();
            $table->date('akhir_retensi_inaktif')->nullable();
            $table->enum('status', ['aktif','inaktif','dipinjam','didigitalisasi','menunggu_musnah','permanen','musnah'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kode_arsip','status']);
            $table->index(['no_register']);
            $table->index(['akhir_retensi_inaktif']);
        });

        // Lokasi fisik arsip
        Schema::create('arsip_lokasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsip')->onDelete('cascade');
            $table->foreignId('lokasi_penyimpanan_id')->constrained('lokasi_penyimpanan');
            $table->string('no_box', 20)->nullable();
            $table->string('no_rak', 20)->nullable();
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });

        // ── PENERIMAAN (TTA-01) ────────────────────────────────────
        Schema::create('log_penerimaan', function (Blueprint $table) {
            $table->id();
            $table->string('no_tta', 30)->unique()->comment('No. Form TTA-01');
            $table->foreignId('arsip_id')->nullable()->constrained('arsip');
            $table->date('tanggal_terima');
            $table->string('asal_pengirim', 100);
            $table->string('jabatan_pengirim', 100)->nullable();
            $table->enum('jenis_arsip', ['pembiayaan','voucher','surat_masuk','laporan','perjanjian','agunan','identitas','lainnya'])->default('lainnya');
            $table->string('judul_dokumen', 255);
            $table->string('nama_nasabah', 100)->nullable();
            $table->unsignedSmallInteger('jumlah_lembar')->nullable();
            $table->enum('kondisi', ['baik','kurang_baik','tidak_lengkap','rusak'])->default('baik');
            $table->text('keterangan_kondisi')->nullable();
            $table->string('unit_tujuan', 100)->nullable();
            $table->unsignedBigInteger('petugas_penerima');
            $table->enum('status_distribusi', ['menunggu','sudah_distribusi','ditahan'])->default('menunggu');
            $table->date('tanggal_distribusi')->nullable();
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
            $table->index(['tanggal_terima','status_distribusi']);
        });

        // ── PEMINJAMAN (PA-01) ─────────────────────────────────────
        Schema::create('log_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('no_pa', 30)->unique()->comment('No. Form PA-01');
            $table->foreignId('arsip_id')->constrained('arsip');
            $table->unsignedBigInteger('peminjam_id')->comment('user_id peminjam');
            $table->string('nama_peminjam', 100);
            $table->string('jabatan_peminjam', 100)->nullable();
            $table->string('nik_peminjam', 20)->nullable();
            $table->string('unit_kerja_peminjam', 100)->nullable();
            $table->text('keperluan')->nullable();
            $table->enum('jenis_akses', ['fisik','digital','keduanya'])->default('fisik');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_wajib_kembali');
            $table->date('tanggal_kembali_aktual')->nullable();
            $table->enum('status', ['dipinjam','dikembalikan','terlambat','hilang'])->default('dipinjam');
            $table->enum('kondisi_kembali', ['sesuai','tidak_lengkap','rusak','hilang'])->nullable();
            $table->text('keterangan_kerusakan')->nullable();
            $table->unsignedBigInteger('disetujui_oleh')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
            $table->index(['tanggal_wajib_kembali','status']);
        });

        // Perpanjangan peminjaman
        Schema::create('perpanjangan_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('log_peminjaman_id')->constrained('log_peminjaman')->onDelete('cascade');
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_baru_kembali');
            $table->text('alasan');
            $table->enum('status', ['menunggu','disetujui','ditolak'])->default('menunggu');
            $table->unsignedBigInteger('diputuskan_oleh')->nullable();
            $table->date('tanggal_keputusan')->nullable();
            $table->text('catatan_keputusan')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });

        // ── DIGITALISASI ───────────────────────────────────────────
        Schema::create('arsip_digital', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsip')->onDelete('cascade');
            $table->string('nama_file', 255);
            $table->string('path_file', 500);
            $table->string('mime_type', 50)->default('application/pdf');
            $table->unsignedBigInteger('ukuran_file')->comment('bytes');
            $table->unsignedSmallInteger('jumlah_halaman')->nullable();
            $table->unsignedSmallInteger('resolusi_dpi')->nullable();
            $table->enum('mode_warna', ['grayscale','warna','hitam_putih'])->default('grayscale');
            $table->string('hash_sha256', 64)->nullable()->comment('untuk verifikasi integritas');
            $table->boolean('ocr_aktif')->default(false);
            $table->enum('status', ['staging','qc_proses','qc_lulus','qc_gagal','valid','arsip'])->default('staging');
            $table->date('tanggal_digitalisasi');
            $table->unsignedBigInteger('digitalisasi_oleh');
            $table->date('tanggal_verifikasi_hash')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // QC Digitalisasi
        Schema::create('qc_digitalisasi', function (Blueprint $table) {
            $table->id();
            $table->string('no_form_qd', 30)->unique();
            $table->foreignId('arsip_digital_id')->constrained('arsip_digital')->onDelete('cascade');
            $table->string('nama_batch', 100)->nullable();
            $table->unsignedSmallInteger('jumlah_file_batch')->default(1);
            $table->date('tanggal_qc');
            $table->unsignedBigInteger('petugas_qc');
            // 9 kriteria QC
            $table->boolean('qc_kelengkapan_halaman')->default(false);
            $table->boolean('qc_keterbacaan_teks')->default(false);
            $table->boolean('qc_orientasi_halaman')->default(false);
            $table->boolean('qc_area_scan_lengkap')->default(false);
            $table->boolean('qc_kualitas_warna')->default(false);
            $table->boolean('qc_kesesuaian_asli')->default(false);
            $table->boolean('qc_integritas_file')->default(false);
            $table->boolean('qc_penamaan_file')->default(false);
            $table->boolean('qc_metadata_lengkap')->default(false);
            $table->enum('hasil_qc', ['lulus','gagal','perlu_perbaikan'])->default('perlu_perbaikan');
            $table->text('catatan_qc')->nullable();
            $table->date('tanggal_perbaikan')->nullable();
            $table->unsignedBigInteger('disetujui_kabag')->nullable();
            $table->timestamps();
        });

        // ── RETENSI ────────────────────────────────────────────────
        Schema::create('penilaian_retensi', function (Blueprint $table) {
            $table->id();
            $table->string('no_penilaian', 30)->unique();
            $table->date('tanggal_penilaian');
            $table->year('tahun_pemantauan');
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['draft','proses','selesai'])->default('draft');
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });

        Schema::create('penilaian_retensi_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penilaian_retensi_id')->constrained('penilaian_retensi')->onDelete('cascade');
            $table->foreignId('arsip_id')->constrained('arsip');
            $table->enum('rekomendasi', ['musnah','permanen','perpanjang'])->nullable();
            $table->text('alasan')->nullable();
            $table->unsignedBigInteger('dinilai_oleh')->nullable();
            $table->timestamps();
        });

        // ── PEMUSNAHAN ─────────────────────────────────────────────
        Schema::create('usulan_pemusnahan', function (Blueprint $table) {
            $table->id();
            $table->string('no_usulan', 30)->unique();
            $table->date('tanggal_usulan');
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['draft','diajukan','disetujui','ditolak','terlaksana'])->default('draft');
            $table->date('tanggal_persetujuan')->nullable();
            $table->unsignedBigInteger('disetujui_oleh')->nullable();
            $table->text('catatan_persetujuan')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });

        Schema::create('usulan_pemusnahan_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usulan_pemusnahan_id')->constrained('usulan_pemusnahan')->onDelete('cascade');
            $table->foreignId('arsip_id')->constrained('arsip');
            $table->enum('metode_usul', ['shredding','pulping','pembakaran','secure_delete','degaussing','hancur_fisik'])->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Berita Acara Pemusnahan
        Schema::create('berita_acara_pemusnahan', function (Blueprint $table) {
            $table->id();
            $table->string('no_ba', 30)->unique();
            $table->foreignId('usulan_pemusnahan_id')->constrained('usulan_pemusnahan');
            $table->enum('tipe', ['fisik','digital'])->default('fisik');
            $table->date('tanggal_pelaksanaan');
            $table->string('lokasi_pelaksanaan', 150)->nullable();
            $table->enum('metode_pemusnahan', ['shredding','pulping','pembakaran','secure_delete','degaussing','hancur_fisik'])->nullable();
            $table->unsignedSmallInteger('jumlah_arsip')->default(0);
            $table->text('keterangan')->nullable();
            $table->string('path_dokumen', 500)->nullable()->comment('file BA yang di-upload');
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });

        // ── FORM FUKA ──────────────────────────────────────────────
        Schema::create('fuka', function (Blueprint $table) {
            $table->id();
            $table->string('no_fuka', 30)->unique();
            $table->date('tanggal_pengajuan');
            $table->unsignedBigInteger('unit_kerja_id')->nullable();
            $table->string('pengusul', 100);
            $table->text('deskripsi_arsip');
            $table->string('fungsi_terkait', 10)->nullable()->comment('kode KF yang paling dekat');
            $table->string('kode_usulan', 15)->nullable();
            $table->text('alasan');
            $table->enum('status', ['menunggu','dikaji','disetujui','ditolak'])->default('menunggu');
            $table->text('hasil_kajian')->nullable();
            $table->string('kode_baru_ditetapkan', 15)->nullable();
            $table->unsignedBigInteger('dikaji_oleh')->nullable();
            $table->date('tanggal_keputusan')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });

        // ── NOTIFIKASI ─────────────────────────────────────────────
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('tipe', ['retensi','peminjaman','pemusnahan','qc','fuka','sistem'])->default('sistem');
            $table->string('judul', 200);
            $table->text('pesan');
            $table->string('url_aksi', 255)->nullable();
            $table->boolean('is_dibaca')->default(false);
            $table->timestamp('dibaca_at')->nullable();
            $table->foreignId('arsip_id')->nullable()->constrained('arsip')->onDelete('cascade');
            $table->timestamps();
            $table->index(['user_id','is_dibaca']);
        });

        // ── AUDIT LOG ──────────────────────────────────────────────
        Schema::create('audit_log', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('nama_user', 100)->nullable();
            $table->string('aksi', 50)->comment('login, create, update, delete, view, approve, dll.');
            $table->string('model', 100)->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
            $table->index(['user_id','aksi','created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_log');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('fuka');
        Schema::dropIfExists('berita_acara_pemusnahan');
        Schema::dropIfExists('usulan_pemusnahan_detail');
        Schema::dropIfExists('usulan_pemusnahan');
        Schema::dropIfExists('penilaian_retensi_detail');
        Schema::dropIfExists('penilaian_retensi');
        Schema::dropIfExists('qc_digitalisasi');
        Schema::dropIfExists('arsip_digital');
        Schema::dropIfExists('perpanjangan_peminjaman');
        Schema::dropIfExists('log_peminjaman');
        Schema::dropIfExists('log_penerimaan');
        Schema::dropIfExists('arsip_lokasi');
        Schema::dropIfExists('arsip');
    }
};
