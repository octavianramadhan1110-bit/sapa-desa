# DESIGN_GUIDE.md — Panduan Visual SAPA DESA

## 1. Arah Gaya & Referensi Visual

* **Gaya Utama:** *Modern Gov-Tech / Swiss-Editorial* (terinspirasi dari *Smart Nation Singapore*, *GOV.UK*, dan template *Enterprise SaaS* modern di Envato).
* **Prinsip:** Bersih, terang (*light-first*), kontras tajam, garis tipis `1px`, *whitespace* lega, dan menggunakan **fotografi asli** (tanpa ilustrasi kartun atau efek neon/glassmorphism berlebihan).

---

## 2. Palet Warna (Slate Civic & Emerald)

### A. Warna Utama & Netral

| Peran | Token Tailwind | Hex | Penggunaan |
| --- | --- | --- | --- |
| **Latar Halaman** | `bg-canvas` (`slate-50`) | `#F8FAFC` | Background utama `body` |
| **Permukaan Kartu** | `bg-surface` (`white`) | `#FFFFFF` | Kartu konten, tabel, form, navbar |
| **Garis Batas** | `border-line` (`slate-200`) | `#E2E8F0` | Border `1px` kartu, input, pemisah tabel |
| **Primary / Brand** | `bg-civic` (`slate-900`) | `#0F172A` | Sidebar Admin, teks heading, tombol sekunder gelap |
| **Accent / CTA** | `bg-brand` (`emerald-600`) | `#059669` | Tombol CTA utama, progress bar APBDes, link aktif |
| **Accent Hover** | `bg-brand-hover` (`emerald-700`) | `#047857` | Hover tombol CTA utama |
| **Soft Tint** | `bg-brand-tint` (`emerald-50`) | `#ECFDF5` | Latar badge aktif, kotak tanggapan petugas |
| **Teks Sekunder** | `text-muted` (`slate-600`) | `#475569` | Deskripsi, label form, metadata |

### B. Warna Semantik Operasional (Wajib Konsisten)

* **Darurat / Ditolak:** Teks `#DC2626` (`red-600`), Latar `#FEF2F2` (`red-50`), Border `#FECACA` (`red-200`).
* **Siaga / Selesai / Disetujui / Published:** Teks `#15803D` (`green-700`), Latar `#F0FDF4` (`green-50`), Border `#BBF7D0` (`green-200`).
* **Menunggu / Diproses / Bertugas:** Teks `#B45309` (`amber-700`), Latar `#FFFBEB` (`amber-50`), Border `#FDE68A` (`amber-200`).
* **Informasi / Info Bansos:** Teks `#1D4ED8` (`blue-700`), Latar `#EFF6FF` (`blue-50`), Border `#BFDBFE` (`blue-200`).

---

### C. Label Status (Database → UI)

| Nilai | Label | Warna |
| --- | --- | --- |
| `pending` | Menunggu | amber |
| `processing`, `in_progress` | Diproses | amber |
| `ready` | Siap Diambil | green |
| `resolved`, `completed` | Selesai | green |
| `approved` | Disetujui | green |
| `published` | Terbit | green |
| `draft` | Draf | slate |
| `rejected` | Ditolak | red |
| `siaga` | Siaga | green |
| `bertugas` | Sedang Bertugas | amber |
| `tidak_tersedia` | Tidak Tersedia | red |

Status selalu ditulis dengan teks, tidak hanya warna.

---

## 3. Tipografi

* **UI & Heading:** `Plus Jakarta Sans` (Google Fonts, weight `400, 500, 600, 700`). Gunakan `tracking-tight` untuk judul besar.
* **Data & Kode:** `JetBrains Mono` (Google Fonts, weight `400, 500, 600`) khusus untuk nomor tiket (`ADU-2026-001`), kode surat (`SRT-2026-001`), angka APBDes, dan tanggal.

---

## 4. Konfigurasi `tailwind.config.js`

```js
export default {
  content: ["./resources/**/*.blade.php", "./resources/**/*.js"],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'monospace'],
      },
      colors: {
        canvas: '#F8FAFC',
        surface: '#FFFFFF',
        line: '#E2E8F0',
        civic: '#0F172A',
        brand: {
          DEFAULT: '#059669',
          hover: '#047857',
          tint: '#ECFDF5',
        },
        muted: '#475569',
      },
    },
  },
  plugins: [],
};
```

---

## 5. Pola Tata Letak Kunci

1. **Top Utility Bar (`#0F172A`):** Sticky paling atas, menampilkan indikator status siaga ambulans *real-time* dan nomor posko darurat 24 jam.
2. **Bento Grid Beranda:** 4 kartu sejajar dengan border `1px` untuk Status Ambulans, Ringkasan APBDes, Statistik Aduan, dan Layanan Surat.
3. **Panel Admin (Back-End):** Menggunakan **Sidebar Gelap Midnight Slate (`#0F172A`)** dengan aksen menu aktif `emerald-500/20` dan kanvas kerja terang `#F8FAFC`.
4. **Halaman Login & Register:** Layout **Split-Screen** (kiri: panel gelap `#0F172A` dengan foto desa & ringkasan layanan; kanan: form putih bersih).
