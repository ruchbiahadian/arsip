<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\KodeFungsi;
use App\Models\KodeSubFungsi;
use App\Models\KodeCabang;
use App\Models\UnitKerja;
use App\Models\JraMaster;
use App\Models\TingkatKerahasiaan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── PERMISSIONS ──────────────────────────────────────────
        $modules = [
            'parameter'     => ['view','create','edit','delete'],
            'user'          => ['view','create','edit','delete','reset-password'],
            'arsip'         => ['view','create','edit','delete'],
            'penerimaan'    => ['view','create','edit'],
            'penyimpanan'   => ['view','create','edit'],
            'retensi'       => ['view','create','edit','approve'],
            'peminjaman'    => ['view','create','edit','approve'],
            'digitalisasi'  => ['view','create','edit','qc'],
            'pemusnahan'    => ['view','create','edit','approve'],
            'laporan'       => ['view','export'],
            'dashboard'     => ['view'],
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "{$module}.{$action}"]);
            }
        }

        // ── ROLES ─────────────────────────────────────────────────
        $roles = [
            'direksi' => [
                'dashboard.view',
                'arsip.view','penerimaan.view','penyimpanan.view',
                'retensi.view','retensi.approve',
                'peminjaman.view','peminjaman.approve',
                'digitalisasi.view',
                'pemusnahan.view','pemusnahan.approve',
                'laporan.view','laporan.export',
                'user.view',
            ],
            'kabag_sispro' => Permission::all()->pluck('name')->toArray(),
            'petugas_arsip' => [
                'dashboard.view',
                'parameter.view',
                'arsip.view','arsip.create','arsip.edit',
                'penerimaan.view','penerimaan.create','penerimaan.edit',
                'penyimpanan.view','penyimpanan.create','penyimpanan.edit',
                'retensi.view','retensi.create','retensi.edit',
                'peminjaman.view','peminjaman.create','peminjaman.edit',
                'digitalisasi.view','digitalisasi.create','digitalisasi.edit','digitalisasi.qc',
                'pemusnahan.view','pemusnahan.create','pemusnahan.edit',
                'laporan.view','laporan.export',
            ],
            'it_admin' => [
                'dashboard.view',
                'user.view','user.create','user.edit','user.reset-password',
                'arsip.view','digitalisasi.view','digitalisasi.create','digitalisasi.edit',
                'laporan.view',
            ],
            'pegawai' => [
                'dashboard.view',
                'arsip.view',
                'peminjaman.view','peminjaman.create',
                'laporan.view',
            ],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($perms);
        }

        // ── DEFAULT USERS ─────────────────────────────────────────
        $users = [
            ['name'=>'Direktur Utama','email'=>'direksi@hikp.co.id','role'=>'direksi'],
            ['name'=>'Faisal Heriyanto','email'=>'kabag.sispro@hikp.co.id','role'=>'kabag_sispro'],
            ['name'=>'Petugas Arsip','email'=>'petugas.arsip@hikp.co.id','role'=>'petugas_arsip'],
            ['name'=>'IT Admin','email'=>'it.admin@hikp.co.id','role'=>'it_admin'],
            ['name'=>'Pegawai Umum','email'=>'pegawai@hikp.co.id','role'=>'pegawai'],
        ];
        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                ['name'=>$u['name'],'password'=>bcrypt('password'),'email_verified_at'=>now()]
            );
            $user->assignRole($u['role']);
        }

        // ── TINGKAT KERAHASIAAN ───────────────────────────────────
        $kerahasiaan = [
            ['kode'=>'B','nama'=>'Biasa','deskripsi'=>'Dokumen tidak memerlukan perlindungan khusus','urutan'=>1],
            ['kode'=>'T','nama'=>'Terbatas','deskripsi'=>'Akses dibatasi pada pihak tertentu','urutan'=>2],
            ['kode'=>'R','nama'=>'Rahasia','deskripsi'=>'Informasi sensitif, akses sangat dibatasi','urutan'=>3],
            ['kode'=>'SR','nama'=>'Sangat Rahasia','deskripsi'=>'Informasi paling sensitif, hanya Direksi','urutan'=>4],
        ];
        foreach ($kerahasiaan as $k) {
            TingkatKerahasiaan::firstOrCreate(['kode'=>$k['kode']], $k);
        }

        // ── KODE FUNGSI (DKA) ─────────────────────────────────────
        $kodeFungsi = [
            ['kode'=>'PB','nama'=>'Pembiayaan'],
            ['kode'=>'OP','nama'=>'Operasional & Teller'],
            ['kode'=>'DN','nama'=>'Dana dan Jasa'],
            ['kode'=>'AK','nama'=>'Akuntansi dan Keuangan'],
            ['kode'=>'SD','nama'=>'Sumber Daya Manusia'],
            ['kode'=>'KP','nama'=>'Kepatuhan'],
            ['kode'=>'MR','nama'=>'Manajemen Risiko'],
            ['kode'=>'TI','nama'=>'Teknologi Informasi'],
            ['kode'=>'UM','nama'=>'Umum dan Logistik'],
            ['kode'=>'LG','nama'=>'Hukum dan Legal'],
            ['kode'=>'MJ','nama'=>'Direksi dan Manajemen'],
            ['kode'=>'AI','nama'=>'Audit Internal'],
            ['kode'=>'SY','nama'=>'Syariah dan DPS'],
        ];
        foreach ($kodeFungsi as $kf) {
            KodeFungsi::firstOrCreate(['kode'=>$kf['kode']], array_merge($kf, ['created_by'=>1]));
        }

        // ── KODE SUB-FUNGSI ───────────────────────────────────────
        $subFungsi = [
            ['kf'=>'PB','kode'=>'PB.01','nama'=>'Permohonan dan Analisis Pembiayaan','cakupan'=>'Formulir permohonan, analisis kredit, hasil survei'],
            ['kf'=>'PB','kode'=>'PB.02','nama'=>'Akad dan Perjanjian Pembiayaan','cakupan'=>'Akad murabahah/ijarah/musyarakah, surat persetujuan'],
            ['kf'=>'PB','kode'=>'PB.03','nama'=>'Dokumen Agunan dan Jaminan','cakupan'=>'Sertifikat, BPKB, akta fidusia, penilaian agunan'],
            ['kf'=>'PB','kode'=>'PB.04','nama'=>'Monitoring dan Kolektibilitas','cakupan'=>'Laporan kunjungan, data angsuran, surat peringatan'],
            ['kf'=>'PB','kode'=>'PB.05','nama'=>'Restrukturisasi Pembiayaan','cakupan'=>'Dokumen restrukturisasi, akad addendum'],
            ['kf'=>'PB','kode'=>'PB.06','nama'=>'Penyelesaian Pembiayaan Bermasalah','cakupan'=>'SKMHT, AJB, somasi, dokumen lelang'],
            ['kf'=>'PB','kode'=>'PB.07','nama'=>'Pelunasan dan Penutupan Akun','cakupan'=>'Bukti pelunasan, surat lunas, roya agunan'],
            ['kf'=>'OP','kode'=>'OP.01','nama'=>'Voucher Transaksi Harian','cakupan'=>'Voucher setoran, penarikan, pembayaran'],
            ['kf'=>'OP','kode'=>'OP.02','nama'=>'Laporan Kas dan Posisi Harian','cakupan'=>'Laporan posisi kas, mutasi, blotter'],
            ['kf'=>'OP','kode'=>'OP.03','nama'=>'Rekonsiliasi dan Kliring','cakupan'=>'Rekonsiliasi antar-bank, nota debet/kredit'],
            ['kf'=>'AK','kode'=>'AK.01','nama'=>'Laporan Keuangan Bulanan','cakupan'=>'Neraca, laba rugi, arus kas bulanan'],
            ['kf'=>'AK','kode'=>'AK.02','nama'=>'Laporan Keuangan Tahunan/Audited','cakupan'=>'Laporan keuangan tahunan, laporan auditor'],
            ['kf'=>'AK','kode'=>'AK.03','nama'=>'Anggaran dan RKAP','cakupan'=>'RKAP, revisi anggaran, monitoring realisasi'],
            ['kf'=>'AK','kode'=>'AK.04','nama'=>'Perpajakan','cakupan'=>'SPT Tahunan, SPT Masa, bukti potong pajak'],
            ['kf'=>'SD','kode'=>'SD.01','nama'=>'Rekrutmen dan Seleksi','cakupan'=>'Lamaran, CV, hasil tes, psikotes'],
            ['kf'=>'SD','kode'=>'SD.02','nama'=>'Data dan Kontrak Kepegawaian','cakupan'=>'File pegawai, kontrak, SK jabatan'],
            ['kf'=>'SD','kode'=>'SD.03','nama'=>'Penggajian dan Tunjangan','cakupan'=>'Slip gaji, daftar gaji, BPJS'],
            ['kf'=>'KP','kode'=>'KP.01','nama'=>'Laporan Kepatuhan Internal','cakupan'=>'Laporan fungsi kepatuhan, checklist'],
            ['kf'=>'KP','kode'=>'KP.02','nama'=>'Uji Kepatuhan','cakupan'=>'Dokumen compliance testing'],
            ['kf'=>'KP','kode'=>'KP.03','nama'=>'APU-PPT','cakupan'=>'CDD, EDD, laporan PPATK'],
            ['kf'=>'MJ','kode'=>'MJ.01','nama'=>'Keputusan Direksi (KepDir/SKDir)','cakupan'=>'SKDir, KepDir, ketentuan internal'],
            ['kf'=>'MJ','kode'=>'MJ.02','nama'=>'Rapat Direksi','cakupan'=>'Undangan, agenda, notulen, risalah'],
            ['kf'=>'AI','kode'=>'AI.01','nama'=>'Program Kerja Audit','cakupan'=>'PKPT, program audit per unit'],
            ['kf'=>'AI','kode'=>'AI.02','nama'=>'Laporan Hasil Pemeriksaan','cakupan'=>'Laporan audit internal, temuan, rekomendasi'],
            ['kf'=>'SY','kode'=>'SY.01','nama'=>'Fatwa dan Opini Syariah','cakupan'=>'Fatwa DSN-MUI, opini syariah'],
            ['kf'=>'SY','kode'=>'SY.02','nama'=>'Laporan Dewan Pengawas Syariah','cakupan'=>'Laporan pengawasan DPS'],
        ];
        foreach ($subFungsi as $sf) {
            $kf = KodeFungsi::where('kode', $sf['kf'])->first();
            if ($kf) {
                KodeSubFungsi::firstOrCreate(['kode'=>$sf['kode']], [
                    'kode_fungsi_id'=>$kf->id,
                    'kode'=>$sf['kode'],
                    'nama'=>$sf['nama'],
                    'cakupan_arsip'=>$sf['cakupan'],
                    'created_by'=>1,
                ]);
            }
        }

        // ── KODE CABANG ───────────────────────────────────────────
        $cabang = [
            ['kode'=>'00','nama'=>'Kantor Pusat'],
            ['kode'=>'01','nama'=>'Kantor Kas/Cabang 01'],
            ['kode'=>'02','nama'=>'Kantor Kas/Cabang 02'],
            ['kode'=>'04','nama'=>'Kantor Kas/Cabang 04'],
            ['kode'=>'06','nama'=>'Kantor Kas/Cabang 06'],
            ['kode'=>'07','nama'=>'Kantor Kas/Cabang 07'],
            ['kode'=>'08','nama'=>'Kantor Kas/Cabang 08'],
            ['kode'=>'09','nama'=>'Kantor Kas/Cabang 09'],
            ['kode'=>'10','nama'=>'Kantor Kas/Cabang 10'],
            ['kode'=>'12','nama'=>'Kantor Kas/Cabang 12'],
            ['kode'=>'13','nama'=>'Kantor Kas/Cabang 13'],
            ['kode'=>'14','nama'=>'Kantor Kas/Cabang 14'],
            ['kode'=>'16','nama'=>'Kantor Kas/Cabang 16'],
            ['kode'=>'17','nama'=>'Kantor Kas/Cabang 17'],
            ['kode'=>'19','nama'=>'Kantor Kas/Cabang 19'],
        ];
        foreach ($cabang as $c) {
            KodeCabang::firstOrCreate(['kode'=>$c['kode']], array_merge($c,['created_by'=>1]));
        }

        // ── JRA MASTER ────────────────────────────────────────────
        $jra = [
            ['ks'=>'PB.01','aktif'=>2,'inaktif'=>3,'nasib'=>'M'],
            ['ks'=>'PB.02','aktif'=>5,'inaktif'=>5,'nasib'=>'P'],
            ['ks'=>'PB.03','aktif'=>5,'inaktif'=>5,'nasib'=>'P'],
            ['ks'=>'PB.04','aktif'=>2,'inaktif'=>3,'nasib'=>'M'],
            ['ks'=>'PB.05','aktif'=>5,'inaktif'=>5,'nasib'=>'P'],
            ['ks'=>'PB.06','aktif'=>5,'inaktif'=>10,'nasib'=>'P'],
            ['ks'=>'PB.07','aktif'=>5,'inaktif'=>5,'nasib'=>'M'],
            ['ks'=>'OP.01','aktif'=>2,'inaktif'=>3,'nasib'=>'M'],
            ['ks'=>'OP.02','aktif'=>2,'inaktif'=>3,'nasib'=>'M'],
            ['ks'=>'AK.01','aktif'=>2,'inaktif'=>3,'nasib'=>'M'],
            ['ks'=>'AK.02','aktif'=>5,'inaktif'=>10,'nasib'=>'P'],
            ['ks'=>'AK.03','aktif'=>3,'inaktif'=>5,'nasib'=>'M'],
            ['ks'=>'SD.02','aktif'=>5,'inaktif'=>5,'nasib'=>'P'],
            ['ks'=>'SD.03','aktif'=>3,'inaktif'=>5,'nasib'=>'M'],
            ['ks'=>'KP.03','aktif'=>5,'inaktif'=>5,'nasib'=>'P'],
            ['ks'=>'MJ.01','aktif'=>5,'inaktif'=>0,'nasib'=>'P'],
        ];
        foreach ($jra as $j) {
            $ks = KodeSubFungsi::where('kode', $j['ks'])->first();
            if ($ks) {
                JraMaster::firstOrCreate(['kode_sub_fungsi_id'=>$ks->id], [
                    'kode_sub_fungsi_id'=>$ks->id,
                    'retensi_aktif'=>$j['aktif'],
                    'retensi_inaktif'=>$j['inaktif'],
                    'nasib_akhir'=>$j['nasib'],
                    'dasar_hukum'=>'Perka ANRI No. 27/2016',
                    'created_by'=>1,
                ]);
            }
        }

        $this->command->info('✅ Seeding selesai! Database siap digunakan.');
    }
}
