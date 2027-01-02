<?php

namespace Database\Seeders;

use App\Models\AmbulanceRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\Gallery;
use App\Models\LetterRequest;
use App\Models\Official;
use App\Models\Post;
use App\Models\PublicService;
use App\Models\Umkm;
use App\Models\User;
use App\Models\VillageSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi database dengan data awal Desa Cendana Asri.
     */
    public function run(): void
    {
        // 1. Akun Demo Admin & Warga
        $admin = User::updateOrCreate(
            ['email' => 'admin@cendanaasri.desa.id'],
            [
                'name' => 'Admin Desa Cendana Asri',
                'password' => Hash::make('password123'),
                'phone' => '081123456789',
                'rw_address' => 'Balai Desa',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@warga.cendanaasri.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'phone' => '081234567890',
                'rw_address' => 'RW 03 / RT 02',
                'role' => 'warga',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'siti@warga.cendanaasri.id'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password123'),
                'phone' => '081345678901',
                'rw_address' => 'RW 01 / RT 04',
                'role' => 'warga',
                'is_active' => true,
            ]
        );

        // 2. Pengaturan Dinamis Desa (village_settings)
        $settings = [
            'village_name' => 'Desa Cendana Asri',
            'hero_headline' => 'Pelayanan Publik Desa Cendana Asri yang Cepat, Terbuka, dan Terpercaya.',
            'hero_subtitle' => 'Akses informasi bantuan sosial, transparansi APBDes, pengajuan surat pengantar online, aduan warga, dan layanan ambulans desa 24 jam dalam satu portal terpadu.',
            'address' => 'Jl. Poros Desa No. 01, Desa Cendana Asri, Kecamatan Mandiri',
            'emergency_phone' => '0811-2345-6789',
            'driver_name' => 'Pak Hendra Wijaya',
            'ambulance_status' => 'siaga',
            'total_population' => '4.280',
            'total_families' => '1.195',
            'total_rw' => '6',
            'total_hamlets' => '3',
            'history' => "Desa Cendana Asri berdiri pada tahun 1978 sebagai wilayah agraris di Kecamatan Mandiri. Seiring berkembangnya jumlah penduduk dan potensi usaha mikro warga, pemerintah desa terus berinovasi menghadirkan pelayanan publik berbasis digital yang transparan dan mudah diakses seluruh lapisan masyarakat.",
            'vision' => 'Terwujudnya Desa Cendana Asri yang Maju, Mandiri, Transparan, dan Sejahtera melalui Pelayanan Publik Digital.',
            'mission' => "1. Menyelenggarakan tata kelola pemerintahan desa yang bersih, transparan, dan akuntabel.\n2. Mempercepat pelayanan administrasi kependudukan dan surat-menyurat warga secara daring.\n3. Mengembangkan ekonomi lokal melalui pemberdayaan UMKM warga.\n4. Menjaga kesiapsiagaan layanan kesehatan dan tanggap darurat 24 jam.",
            'hero_image_path' => null,
        ];

        foreach ($settings as $key => $value) {
            VillageSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 3. Kategori (post, complaint, umkm, gallery termasuk Bukti Pengerjaan)
        $catBansos = Category::updateOrCreate(
            ['slug' => 'info-bansos'],
            ['name' => 'Info Bansos', 'type' => 'post']
        );
        $catPembangunan = Category::updateOrCreate(
            ['slug' => 'pembangunan'],
            ['name' => 'Pembangunan', 'type' => 'post']
        );
        $catPosyandu = Category::updateOrCreate(
            ['slug' => 'posyandu-kesehatan'],
            ['name' => 'Posyandu & Kesehatan', 'type' => 'post']
        );
        Category::updateOrCreate(
            ['slug' => 'agenda-desa'],
            ['name' => 'Agenda', 'type' => 'post']
        );

        $catJalan = Category::updateOrCreate(
            ['slug' => 'infrastruktur-jalan'],
            ['name' => 'Infrastruktur Jalan', 'type' => 'complaint']
        );
        $catDrainase = Category::updateOrCreate(
            ['slug' => 'kebersihan-drainase'],
            ['name' => 'Kebersihan & Drainase', 'type' => 'complaint']
        );
        Category::updateOrCreate(
            ['slug' => 'penerangan-listrik'],
            ['name' => 'Penerangan & Listrik', 'type' => 'complaint']
        );

        $catKuliner = Category::updateOrCreate(
            ['slug' => 'kuliner'],
            ['name' => 'Kuliner', 'type' => 'umkm']
        );
        $catKerajinan = Category::updateOrCreate(
            ['slug' => 'kerajinan'],
            ['name' => 'Kerajinan', 'type' => 'umkm']
        );
        $catPertanian = Category::updateOrCreate(
            ['slug' => 'pertanian-olahan'],
            ['name' => 'Pertanian & Olahan', 'type' => 'umkm']
        );

        $catGaleriKegiatan = Category::updateOrCreate(
            ['slug' => 'kegiatan-warga'],
            ['name' => 'Kegiatan Warga', 'type' => 'gallery']
        );
        $catGaleriBukti = Category::updateOrCreate(
            ['slug' => 'bukti-pengerjaan'],
            ['name' => 'Bukti Pengerjaan', 'type' => 'gallery']
        );

        // 4. Perangkat Desa (officials)
        $officials = [
            ['name' => 'H. Ahmad Fauzi, S.Sos.', 'position' => 'Kepala Desa', 'division' => 'Pimpinan Pemerintahan Desa', 'display_order' => 1],
            ['name' => 'Rina Kusuma, S.AP.', 'position' => 'Sekretaris Desa', 'division' => 'Sekretariat & Administrasi Umum', 'display_order' => 2],
            ['name' => 'Dedi Kurniawan, S.E.', 'position' => 'Kaur Keuangan', 'division' => 'Pengelolaan APBDes & Aset', 'display_order' => 3],
            ['name' => 'Nurul Hidayah', 'position' => 'Kasi Pelayanan', 'division' => 'Pelayanan Surat & Kependudukan', 'display_order' => 4],
            ['name' => 'Slamet Riyadi', 'position' => 'Kasi Kesejahteraan', 'division' => 'Bansos, Kesehatan & Pemberdayaan', 'display_order' => 5],
            ['name' => 'Agus Pratama', 'position' => 'Kepala Dusun Krajan', 'division' => 'Koordinasi Wilayah RW 01 - RW 02', 'display_order' => 6],
        ];

        foreach ($officials as $official) {
            Official::updateOrCreate(['name' => $official['name']], $official);
        }

        // 5. Transparansi APBDes (budgets)
        $budgets = [
            ['fiscal_year' => 2026, 'type' => 'pendapatan', 'sector_name' => 'Dana Desa (APBN)', 'budget_amount' => 950000000, 'realized_amount' => 760000000, 'notes' => 'Pencairan Tahap I dan II'],
            ['fiscal_year' => 2026, 'type' => 'pendapatan', 'sector_name' => 'Alokasi Dana Desa (ADD)', 'budget_amount' => 420000000, 'realized_amount' => 336000000, 'notes' => 'Alokasi Kabupaten'],
            ['fiscal_year' => 2026, 'type' => 'pendapatan', 'sector_name' => 'Pendapatan Asli Desa (PADes)', 'budget_amount' => 130000000, 'realized_amount' => 98000000, 'notes' => 'BUMDes & Retribusi Pasar Desa'],
            ['fiscal_year' => 2026, 'type' => 'belanja', 'sector_name' => 'Pembangunan Infrastruktur Desa', 'budget_amount' => 620000000, 'realized_amount' => 495000000, 'notes' => 'Pavingisasi jalan & perbaikan drainase'],
            ['fiscal_year' => 2026, 'type' => 'belanja', 'sector_name' => 'Penyelenggaraan Pemerintahan', 'budget_amount' => 410000000, 'realized_amount' => 340000000, 'notes' => 'Operasional Balai Desa & layanan warga'],
            ['fiscal_year' => 2026, 'type' => 'belanja', 'sector_name' => 'Pemberdayaan Masyarakat & UMKM', 'budget_amount' => 270000000, 'realized_amount' => 205000000, 'notes' => 'Pelatihan UMKM & ketahanan pangan'],
            ['fiscal_year' => 2026, 'type' => 'belanja', 'sector_name' => 'Kesehatan, Posyandu & Tanggap Darurat', 'budget_amount' => 200000000, 'realized_amount' => 154000000, 'notes' => 'Operasional Posyandu & Ambulans Desa'],
        ];

        foreach ($budgets as $budget) {
            Budget::updateOrCreate(
                ['fiscal_year' => $budget['fiscal_year'], 'type' => $budget['type'], 'sector_name' => $budget['sector_name']],
                $budget
            );
        }

        // 6. Info Bansos & Agenda (posts) - 3 published + 1 draft
        Post::updateOrCreate(
            ['slug' => 'jadwal-penyaluran-blt-desa-tahap-ii-2026'],
            [
                'user_id' => $admin->id,
                'category_id' => $catBansos->id,
                'title' => 'Jadwal Penyaluran BLT Desa Tahap II Tahun 2026',
                'excerpt' => 'Penyaluran bantuan langsung tunai dilaksanakan di Pendopo Balai Desa secara bergiliran per RW untuk menghindari antrean.',
                'content' => "Pemerintah Desa Cendana Asri menginformasikan jadwal penyaluran Bantuan Langsung Tunai (BLT) Desa Tahap II Tahun 2026.\n\nHarap warga penerima manfaat membawa surat undangan resmi dan dokumen identitas asli saat hadir sesuai sesi RW masing-masing.",
                'event_date' => '2026-06-15',
                'location' => 'Pendopo Balai Desa Cendana Asri',
                'rw_session' => 'Sesi 1: RW 01-03 (08.30 WIB) | Sesi 2: RW 04-06 (10.30 WIB)',
                'thumbnail_path' => 'posts/blt-desa.jpg',
                'status' => 'published',
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'posyandu-balita-dan-lansia-bulan-juni-2026'],
            [
                'user_id' => $admin->id,
                'category_id' => $catPosyandu->id,
                'title' => 'Jadwal Posyandu Balita & Lansia Bulan Juni 2026',
                'excerpt' => 'Pemeriksaan kesehatan rutin balita, imunisasi, pemberian PMT, serta cek tekanan darah lansia gratis di Poskesdes.',
                'content' => "Kegiatan Posyandu rutin dilaksanakan bersama bidan desa dan kader kesehatan Desa Cendana Asri.\n\nWarga diharapkan membawa buku KIA untuk pemeriksaan balita.",
                'event_date' => '2026-06-10',
                'location' => 'Poskesdes Dusun Krajan',
                'rw_session' => 'Seluruh RW (08.00 - 11.30 WIB)',
                'thumbnail_path' => 'posts/posyandu.jpg',
                'status' => 'published',
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'perbaikan-drainase-dusun-melati-dimulai'],
            [
                'user_id' => $admin->id,
                'category_id' => $catPembangunan->id,
                'title' => 'Pengerjaan Perbaikan Saluran Drainase Dusun Melati Dimulai',
                'excerpt' => 'Normalisasi dan betonisasi saluran drainase sepanjang 350 meter untuk mencegah genangan saat musim hujan.',
                'content' => "Tim Pelaksana Kegiatan Desa mulai mengerjakan perbaikan saluran drainase di Dusun Melati RW 03 dan RW 04.\n\nWarga diimbau berhati-hati saat melintas di sekitar area pengerjaan material.",
                'event_date' => '2026-06-05',
                'location' => 'Dusun Melati (RW 03 - RW 04)',
                'rw_session' => 'RW 03 & RW 04',
                'thumbnail_path' => 'posts/drainase.jpg',
                'status' => 'published',
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'draf-rencana-musyawarah-desa-2027'],
            [
                'user_id' => $admin->id,
                'category_id' => $catPembangunan->id,
                'title' => 'Draf Rencana Musyawarah Desa Tahun 2027',
                'excerpt' => 'Dokumen internal persiapan musyawarah perencanaan pembangunan desa.',
                'content' => 'Konten ini masih berstatus draf dan tidak boleh tampil di halaman publik.',
                'status' => 'draft',
            ]
        );

        // 7. Layanan Surat (public_services)
        $srvDomisili = PublicService::updateOrCreate(
            ['slug' => 'surat-keterangan-domisili'],
            [
                'title' => 'Surat Keterangan Domisili',
                'requirements' => "1. Foto/Scan KTP Asli\n2. Foto/Scan Kartu Keluarga (KK)\n3. Surat Pengantar RT/RW",
                'procedure' => "1. Ajukan permohonan melalui Portal SAPA DESA.\n2. Unggah foto berkas pendukung.\n3. Admin memverifikasi data dan menerbitkan surat.\n4. Ambil surat fisik di Balai Desa saat status Siap Diambil.",
                'estimated_time' => '1 Hari Kerja',
                'fee_info' => 'Rp0 (Gratis)',
                'status' => 'published',
            ]
        );

        PublicService::updateOrCreate(
            ['slug' => 'surat-pengantar-ktp-kk'],
            [
                'title' => 'Surat Pengantar KTP / Kartu Keluarga',
                'requirements' => "1. Foto/Scan KK Lama\n2. Akta Kelahiran / Surat Nikah (jika pembaruan data)\n3. Surat Pengantar RT/RW",
                'procedure' => "1. Pilih jenis layanan pengantar KTP/KK.\n2. Isi keperluan pengajuan dan unggah berkas.\n3. Tunggu konfirmasi Admin untuk pengambilan pengantar ke Kecamatan.",
                'estimated_time' => '1 Hari Kerja',
                'fee_info' => 'Rp0 (Gratis)',
                'status' => 'published',
            ]
        );

        PublicService::updateOrCreate(
            ['slug' => 'surat-keterangan-tidak-mampu'],
            [
                'title' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'requirements' => "1. Foto/Scan KTP & KK\n2. Surat Pengantar RT/RW\n3. Keterangan keperluan (Pendidikan / Kesehatan)",
                'procedure' => "1. Ajukan SKTM online dengan menuliskan keperluan secara jelas.\n2. Verifikasi oleh Kasi Kesejahteraan.\n3. Pengambilan surat di loket pelayanan Balai Desa.",
                'estimated_time' => '1-2 Hari Kerja',
                'fee_info' => 'Rp0 (Gratis)',
                'status' => 'published',
            ]
        );

        PublicService::updateOrCreate(
            ['slug' => 'surat-keterangan-usaha'],
            [
                'title' => 'Surat Keterangan Usaha (SKU)',
                'requirements' => "1. Foto/Scan KTP Pemilik Usaha\n2. Foto/Scan KK\n3. Informasi nama usaha dan alamat lokasi usaha",
                'procedure' => "1. Isi formulir pengajuan SKU di SAPA DESA.\n2. Verifikasi lokasi usaha oleh perangkat desa.\n3. Ambil surat resmi di Balai Desa.",
                'estimated_time' => '1 Hari Kerja',
                'fee_info' => 'Rp0 (Gratis)',
                'status' => 'published',
            ]
        );

        // 8. Direktori UMKM Warga (umkms) - 3 published + 1 draft
        Umkm::updateOrCreate(
            ['slug' => 'keripik-singkong-bu-sari'],
            [
                'category_id' => $catKuliner->id,
                'business_name' => 'Keripik Singkong Bu Sari',
                'owner_name' => 'Ibu Sari Wahyuni',
                'dusun_address' => 'Dusun Krajan RW 01',
                'whatsapp_number' => '6281234560001',
                'price_range' => 'Rp 12.000 - Rp 25.000',
                'description' => 'Keripik singkong renyah varian balado, keju, dan original tanpa bahan pengawet.',
                'photo_path' => 'umkms/keripik-singkong.jpg',
                'status' => 'published',
            ]
        );

        Umkm::updateOrCreate(
            ['slug' => 'anyaman-bambu-pak-karno'],
            [
                'category_id' => $catKerajinan->id,
                'business_name' => 'Anyaman Bambu Pak Karno',
                'owner_name' => 'Bapak Karno',
                'dusun_address' => 'Dusun Melati RW 03',
                'whatsapp_number' => '6281234560002',
                'price_range' => 'Rp 35.000 - Rp 150.000',
                'description' => 'Kerajinan besek, tampah, tudung saji, dan lampu hias anyaman bambu berkualitas.',
                'photo_path' => 'umkms/anyaman-bambu.jpg',
                'status' => 'published',
            ]
        );

        Umkm::updateOrCreate(
            ['slug' => 'madu-hutan-cendana'],
            [
                'category_id' => $catPertanian->id,
                'business_name' => 'Madu Hutan Cendana',
                'owner_name' => 'Kelompok Tani Karya Mandiri',
                'dusun_address' => 'Dusun Harapan RW 05',
                'whatsapp_number' => '6281234560003',
                'price_range' => 'Rp 65.000 - Rp 120.000',
                'description' => 'Madu murni hasil panen petani lebah desa, dikemas higienis dalam botol kaca.',
                'photo_path' => 'umkms/madu-hutan.jpg',
                'status' => 'published',
            ]
        );

        Umkm::updateOrCreate(
            ['slug' => 'draf-katering-rumahan'],
            [
                'category_id' => $catKuliner->id,
                'business_name' => 'Draf Katering Rumahan',
                'owner_name' => 'Calon UMKM',
                'dusun_address' => 'Dusun Krajan RW 02',
                'whatsapp_number' => '6281234560004',
                'price_range' => 'Rp 20.000',
                'description' => 'Masih menunggu verifikasi admin.',
                'status' => 'draft',
            ]
        );

        // 9. Galeri (galleries) - termasuk Bukti Pengerjaan
        Gallery::updateOrCreate(
            ['title' => 'Gotong Royong Pembersihan Saluran Air RW 03'],
            [
                'category_id' => $catGaleriKegiatan->id,
                'description' => 'Warga RW 03 bersama perangkat desa membersihkan saluran air menjelang musim penghujan.',
                'image_path' => 'galleries/sample-gotong-royong.jpg',
                'status' => 'published',
            ]
        );

        Gallery::updateOrCreate(
            ['title' => 'Bukti Pengerjaan Setup Proyek & Database SAPA DESA'],
            [
                'category_id' => $catGaleriBukti->id,
                'description' => 'Dokumentasi pengerjaan struktur Laravel 10, Tailwind CSS, dan skema 12 tabel MySQL SAPA DESA.',
                'image_path' => 'galleries/bukti-pengerjaan-1.jpg',
                'status' => 'published',
            ]
        );

        // 10. Contoh Transaksi Warga (Budi) untuk Pengujian Dashboard Warga & Admin
        LetterRequest::updateOrCreate(
            ['request_code' => 'SRT-2026-001'],
            [
                'user_id' => $budi->id,
                'public_service_id' => $srvDomisili->id,
                'purpose' => 'Persyaratan administrasi pendaftaran sekolah anak.',
                'status' => 'processing',
                'admin_note' => 'Berkas sudah diverifikasi, surat sedang ditandatangani Kepala Desa.',
            ]
        );

        Complaint::updateOrCreate(
            ['ticket_code' => 'ADU-2026-001'],
            [
                'user_id' => $budi->id,
                'category_id' => $catJalan->id,
                'title' => 'Pohon Tumbang Menutup Sebagian Jalan Poros RW 03',
                'priority' => 'darurat',
                'location' => 'Jl. Melati No. 12, RW 03',
                'description' => 'Dahan pohon besar patah akibat angin kencang dan menghalangi akses kendaraan.',
                'status' => 'in_progress',
                'admin_response' => 'Tim Siaga Desa dan Linmas sudah menuju lokasi untuk pembersihan.',
            ]
        );

        Complaint::updateOrCreate(
            ['ticket_code' => 'ADU-2026-002'],
            [
                'user_id' => $budi->id,
                'category_id' => $catDrainase->id,
                'title' => 'Saluran Air Depan Pos Ronda Tersumbat',
                'priority' => 'normal',
                'location' => 'RT 02 / RW 03',
                'description' => 'Terdapat tumpukan sampah dan sedimentasi di gorong-gorong.',
                'status' => 'resolved',
                'admin_response' => 'Sudah dibersihkan bersama tim kebersihan desa.',
            ]
        );

        AmbulanceRequest::updateOrCreate(
            ['request_code' => 'AMB-2026-001'],
            [
                'user_id' => $budi->id,
                'patient_name' => 'Bapak Suparman',
                'pickup_address' => 'Jl. Melati RT 02 / RW 03, Desa Cendana Asri',
                'destination_hospital' => 'RSUD Mandiri',
                'pickup_datetime' => now()->addDays(2)->setTime(8, 0),
                'notes' => 'Kontrol rutin poli penyakit dalam.',
                'status' => 'approved',
                'admin_note' => 'Ambulans dijadwalkan menjemput pukul 08.00 WIB bersama Pak Hendra.',
            ]
        );
    }
}
