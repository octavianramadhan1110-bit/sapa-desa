# SITEMAP.md — Struktur Halaman & Alur Pengguna

## 1. Struktur Navigasi Utama (Front-End)

Agar tampilan tetap bersih ala Envato, navbar dibatasi menjadi **4 menu utama + 1 tombol akun**:

1. **Beranda** (`/`)
2. **Profil Desa** *(Dropdown)*:
   * Tentang & Demografi (`/profil`)
   * Perangkat Desa (`/perangkat-desa`)
   * Transparansi APBDes (`/apbdes`)
3. **Layanan** *(Dropdown)*:
   * Surat Pengantar & Persyaratan (`/layanan-surat`)
   * Aduan Warga (`/aduan`)
   * Ambulans Desa (`/ambulans`)
4. **Informasi** *(Dropdown)*:
   * Info Bansos & Agenda (`/info-bansos`)
   * Direktori UMKM Warga (`/umkm`)
   * Galeri & Bukti Pengerjaan (`/galeri`)
5. **Tombol Akun:** `Masuk` (`/login`) untuk tamu, atau `Aktivitas Saya` (`/warga/aktivitas`) untuk warga yang sudah login.

---

## 2. Rincian Isi Tiap Halaman

### A. Front-End Publik

* **Beranda (`/`):** Top Utility Bar (status ambulans), Split Hero dinamis, 4-Card Bento Grid (Ambulans, APBDes, Respons Aduan, Layanan Surat), 3 kartu Info/Bansos terbaru, 3 kartu UMKM unggulan, dan cuplikan Galeri.
* **Profil & Demografi (`/profil`):** Sejarah singkat, visi-misi, lokasi Balai Desa, dan kartu angka demografi (jumlah penduduk, KK, dusun/RW) dari `village_settings`.
* **Perangkat Desa (`/perangkat-desa`):** Grid foto, nama, jabatan, dan bidang tugas perangkat desa.
* **Transparansi APBDes (`/apbdes`):** Filter tahun anggaran, kartu ringkasan total pendapatan & belanja, serta *progress bar* persentase realisasi tiap bidang.
* **Info Bansos & Agenda (`/info-bansos` & `/info-bansos/{slug}`):** Pencarian kata kunci, filter kategori (*Info Bansos, Pembangunan, Posyandu/Kesehatan, Agenda*), detail jadwal/lokasi/sesi RW, serta catatan privasi NIK/KK.
* **Layanan Surat (`/layanan-surat`):** Pencarian panduan syarat berkas surat (Domisili, KTP/KK, SKTM, SKU) + tombol **"Ajukan Surat Online"** (mengarah ke login jika tamu).
* **Aduan Warga (`/aduan`):** Rekap publik aduan (nama pelapor disamarkan, tanpa deskripsi, lokasi detail, atau foto), filter prioritas (`darurat`/`normal`) dan status, serta tombol buat aduan baru.
* **Ambulans Desa (`/ambulans`):** Jalur 1 Darurat (status siaga *live* & kontak posko tanpa login) + Jalur 2 Terjadwal (form pengajuan rujukan RS khusus warga login).
* **Direktori UMKM (`/umkm`):** Pencarian & filter kategori usaha warga, foto produk, kisaran harga, dusun, dan tombol **Hubungi via WhatsApp**.
* **Galeri (`/galeri`):** Filter kategori foto termasuk kategori wajib **"Bukti Pengerjaan"** dengan modal *lightbox*.

### B. Area Warga Login (`/warga/aktivitas`)

* Satu halaman terpadu dengan 3 tab: **Pengajuan Surat Saya**, **Aduan Saya**, dan **Jadwal Ambulans Saya**, lengkap dengan kode tiket, status terbaru, dan catatan balasan Admin.

### C. Panel Admin (`/admin/*`)

* **Dashboard:** KPI dinamis (Surat menunggu, Aduan darurat aktif, Ambulans aktif, UMKM terverifikasi, Info published/draft) + tombol cepat ubah status siaga ambulans.
* **Manajemen Layanan:** Kelola Pengajuan Surat, Kelola Aduan (Darurat `pending` otomatis di atas), Kelola Ambulans Terjadwal.
* **Manajemen Konten:** CRUD Info & Bansos, CRUD Layanan Surat, CRUD APBDes, CRUD UMKM, CRUD Perangkat Desa, CRUD Kategori, CRUD Galeri.
* **Sistem:** Pengaturan Profil Desa (`village_settings`) & Kelola Akun Warga (toggle `is_active`).

---

## 3. Alur Utama Pengunjung

1. **Alur Darurat (Tanpa Login):** Pengunjung buka Beranda → Cek status ambulans di Top Bar → Klik kontak posko darurat 24 jam.
2. **Alur Layanan Warga (Login):** Tamu klik *Ajukan Surat* / *Lapor Aduan* → Diarahkan ke `/login` atau `/register` (role otomatis `warga`) → Isi form + upload foto/berkas → Pantau status di `/warga/aktivitas` setelah diproses Admin.
3. **Alur Publikasi Admin:** Admin login → Tambah konten berstatus `draft` → Cek di Front-End (tidak tampil; URL detail Info menghasilkan `404`) → Ubah ke `published` → Konten tampil di Front-End.
