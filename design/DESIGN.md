# Design System — Portal Web Institut Teknologi Khatulistiwa

Dokumen ini merangkum sistem visual dari berkas HTML dan tangkapan layar di folder `design/`.

## 1. Arah Visual

- Gaya bersih, akademik, institusional, dan informatif.
- Fondasi terang dengan navigasi biru tua dan aksen oranye sebagai penanda tindakan serta elemen aktif.
- Hierarki kuat melalui judul tebal, panel putih, garis pembatas tipis, dan kartu dengan sudut lembut.
- Antarmuka publik bersifat terbuka dan luas; antarmuka admin menggunakan sidebar tetap dan area konten padat.

## 2. Warna

### Warna utama

| Token | Nilai | Penggunaan |
|---|---|---|
| `light-primary` | `#0F294A` | Sidebar, header admin, tombol utama, teks judul, elemen institusi |
| `light-on-primary` | `#FFFFFF` | Teks dan ikon di atas warna primer |
| `light-primary-container` | `#D5E3FF` | Permukaan/badge primer lembut, teks sekunder di atas latar gelap |
| `light-on-primary-container` | `#001B3B` | Teks pada primary container |
| `accent` | `#F26411` | Aksen, badge aktif, garis navigasi, notifikasi, logo admin |
| `on-accent` | `#00142F` | Teks pada aksen |
| `light-secondary` | `#C2410C` | Tombol sekunder, menu aktif admin, label penekanan |
| `light-on-secondary` | `#FFFFFF` | Teks pada warna sekunder |
| `light-secondary-container` | `#FFEDE7` | Permukaan sekunder lembut |
| `light-on-secondary-container` | `#581E00` | Teks pada secondary container |

### Permukaan dan teks

| Token | Nilai | Penggunaan |
|---|---|---|
| `light-background` | `#FAF9FC` | Latar halaman alternatif |
| `light-surface` | `#FAF9FC` | Latar utama aplikasi |
| `light-surface-container-lowest` | `#FFFFFF` | Header, kartu, panel, dan bidang masukan |
| `light-surface-container-low` | `#F5F3F6` | Latar seksi, header tabel, dan permukaan lapisan rendah |
| `light-surface-container` | `#EFEDF1` | Permukaan netral, tombol dinonaktifkan |
| `light-surface-container-high` | `#E9E7EB` | Lapisan permukaan tinggi |
| `light-on-surface` | `#1B1B1E` | Teks utama |
| `light-on-surface-variant` | `#44474E` | Teks sekunder dan placeholder |
| `light-outline` | `#74777F` | Outline khusus |
| `light-outline-variant` | `#C4C6CF` | Garis kartu, pembatas, dan outline bidang masukan |

### Status

| Status | Dasar | Permukaan lembut | Teks pada permukaan lembut |
|---|---|---|---|
| Sukses | `#15803D` | `#DCFCE7` | `#14532D` |
| Peringatan | `#B45309` | `#FEF3C7` | `#78350F` |
| Error | `#BA1A1A` | `#FFDAD6` | `#93000A` |

Gunakan warna sukses untuk status “Terbit”, peringatan untuk “Tinjauan”, dan error untuk tindakan hapus atau validasi.

## 3. Tipografi

### Rangkaian font

- **Display, headline, dan title:** `Red Hat Text`, sans-serif.
- **Body dan label:** `Radio Canada Big`, sans-serif.
- **Kode atau nilai monospaced, bila diperlukan:** `Spline Sans Mono`, sans-serif.
- Ikon: `Material Symbols Outlined`.

### Skala teks

| Token | Ukuran / Line-height | Berat | Spasi huruf |
|---|---|---|---|
| `display-lg` | 44px / 52px | 700 | -0.5px |
| `display-lg-mobile` | 30px / 38px | 700 | -0.25px |
| `headline-lg` | 34px / 42px | 700 | -0.25px |
| `headline-lg-mobile` | 26px / 34px | 700 | -0.2px |
| `headline-md` | 24px / 32px | 700 | -0.15px |
| `title-lg` | 20px / 28px | 600 | normal |
| `title-md` | 16px / 24px | 600 | normal |
| `body-lg` | 16px / 26px | 400 | normal |
| `body-md` | 14px / 22px | 400 | normal |
| `label-lg` | 14px / 20px | 600 | normal |
| `label-sm` | 12px / 16px | 500 | 0.4px |

Aturan tipografi:

- Judul halaman menggunakan `headline-lg` atau `headline-md`.
- Judul kartu menggunakan `title-lg` atau `title-md`.
- Teks deskripsi memakai `body-lg` untuk konten utama dan `body-md` untuk data sekunder.
- Label, navigasi, tombol, dan kolom tabel memakai `label-lg` atau `label-sm`.
- Label pembeda bagian ditulis kapital dengan warna sekunder atau varian permukaan.
- Angka ringkasan dan tahun memakai tampilan tabular.

## 4. Jarak dan Tata Letak

### Spacing

| Token | Nilai |
|---|---|
| `gutter-xs` | 4px |
| `gutter-sm` | 8px |
| `gutter-md` | 16px |
| `gutter-lg` | 24px |
| `gutter-xl` | 32px |
| `section` | 56px |
| `page-margin` | 32px |

### Tata letak

- Kontainer publik maksimum: `max-w-7xl` (1280px), dengan padding horizontal `gutter-xl`.
- Header publik tingginya 80px; top bar admin tingginya 64px.
- Sidebar admin lebarnya 256px.
- Halaman diberi grid responsif 1–12 kolom.
- Jarak antar seksi utama: `section` atau `gutter-xl`.
- Jarak antar kartu: `gutter-md` atau `gutter-lg`.
- Form memakai susunan vertikal atau dua kolom pada layar lebar.

### Sudut

| Token | Nilai |
|---|---|
| `sm` | 4px |
| `DEFAULT` / `md` | 8px |
| `lg` | 12px |
| `xl` | 16px |
| `full` | 9999px |

Kartu dan panel utama memakai sudut `lg`; tombol, bidang, dan badge memakai sudut `md` atau `sm`; avatar/logo dapat memakai sudut `md`; avatar indikator dapat menggunakan sudut penuh.

## 5. Komponen

### Navigasi institusi

- Header putih dengan garis pembatas bawah.
- Identitas institut terdiri atas ikon, nama institusi, dan label portal.
- Navigasi utama horizontal pada desktop; tautan aktif memakai garis aksen oranye.
- Tombol “Portal Admin” menggunakan tombol primer.
- Posisi header tetap/sticky pada halaman publik.

### Sidebar admin

- Latar `light-primary`, lebar 256px, tinggi minimum layar.
- Brand admin di bagian atas.
- Item aktif memakai latar `light-secondary` dan teks putih.
- Item tidak aktif memakai teks primary-container dan latar transparan saat hover.
- Informasi akun dan tombol keluar ditempatkan di bagian bawah.

### Tombol

| Variasi | Tampilan | Status/aksi |
|---|---|---|
| Primer | Latar primer, teks putih, border primer | Aksi utama seperti masuk atau simpan |
| Sekunder | Latar secondary, teks putih, border secondary | Aksi eksplorasi atau konversi sekunder |
| Tersier | Latar putih, teks primer, border outline | Aksi netral atau batal |
| Dengan ikon | Tombol primer/tersier dengan ikon Material Symbols | Tambah, unduh, atau aksi bertemu dengan ikon |

- Ukuran umum: horizontal `gutter-lg` atau `gutter-md`, vertikal `gutter-sm` atau `gutter-xs`.
- Transisi warna/opacity 120ms dengan easing `ease-out`.

### Bidang masukan

- Latar putih, border outline-variant, sudut 8px.
- Tinggi berdasarkan padding vertikal `gutter-sm` dan baris teks body-md.
- Label memakai `label-sm` atau `label-lg` dengan jarak `gutter-xs` ke bidang.
- Placeholder memakai `light-on-surface-variant`.
- State fokus: border dan ring tipis berwarna `light-primary`.
- Input pencarian memiliki ikon pencarian di sisi kiri.
- Mendukung text, email, password, number, search, select, checkbox, textarea, dan tombol aksi.

### Badge

- Badge status: ukuran kecil, latar container status, teks gelap status, sudut `sm`.
- `badge-success`: latar success-container dan teks on-success-container.
- `badge-warning`: latar warning-container dan teks on-warning-container.
- `badge-status`: latar primary-container dan teks on-primary-container.
- `badge-dot`: titik oranye berukuran 10px untuk penanda aktif.

### Kartu

- Permukaan kartu putih atau surface-container-lowest.
- Border tipis outline-variant dan sudut `lg`.
- Variasi:
  - `card-elevated`: gambar di atas, konten di bawah, border tipis.
  - `card-action`: header metadata, judul, ringkasan, dan footer aksi.
  - `metric card`: label kecil, angka besar primer/sekunder, catatan sekunder.
  - `program card`: kartu ringkas untuk identitas program studi.
- Padding kartu standar `gutter-lg` atau `gutter-xl`.
- Gambar memakai `object-cover`, sudut atas/luar 12px, dan border pembatas bila berada di kartu.

### Tabel

- Permukaan putih dengan border outline-variant dan sudut `lg`.
- Header latar surface-container-low dan teks label-lg.
- Baris dipisahkan garis outline-variant.
- Sel memakai padding `gutter-md` horizontal dan `gutter-sm` vertikal.
- Baris mendukung hover latar surface-container-low.
- Mendukung pencarian, pengurutan, status, aksi sunting/hapus, dan respons scroll horizontal.

### Panel dan seksi

- Panel utama memakai latar surface-container-lowest, border outline-variant, sudut `lg`, dan padding `gutter-xl`.
- Seksi informasional menggunakan surface-container-low atau latar transparan.
- Pemisah antar seksi memakai border tipis dan jarak `section` atau `gutter-lg`.
- Panel profil singkat dan detail publikasi memakai susunan dua kolom pada desktop.

### Hero slider

- Tinggi minimum sekitar 480px.
- Gambar latar dengan lapisan warna primer 80%.
- Konten terpusat vertikal dengan lebar teks maksimum 672px.
- Label oranye, judul display, deskripsi, tombol primer/sekunder, dan tombol putih.
- Navigasi berupa dot indikator serta tombol panah bundar persegi 40px.

### Komponen khusus halaman

- **Berita:** daftar arsip berbentuk tombol/daftar, detail berita dengan gambar 320px dan konten artikel.
- **Publikasi:** panel pencarian/filter, kartu hasil publikasi, metadata tahun/jenis/jurnal, badge status, dan pagination.
- **Peneliti:** kartu identitas 12 kolom, foto profil, bidang riset, daftar publikasi, dan tautan penelitian.
- **Login:** panel identitas institusi dan kartu login berpusat, dengan ikon pada bidang email/kata sandi.
- **Admin:** top bar, sidebar, kartu metrik, tabel publikasi, formulir tambah/sunting, dan aksi tabel.

## 6. Interaksi dan Motion

- Perubahan state: 120ms, easing `ease-out`.
- Munculnya permukaan: 260ms, easing `cubic-bezier(0.2, 0, 0, 1)`.
- Hover link mengubah warna menjadi primer atau sekunder.
- Hover tombol utama dapat mengurangi opacity; tombol tersier mengubah permukaan menjadi surface-container-low.
- Tindakan tabel menampilkan ikon sunting berwarna primer dan hapus berwarna error.
- Fokus masukan memakai border dan ring primer.

## 7. Responsivitas

- `sm`: grid 2 kolom untuk kartu metrik.
- `md`: navigasi publik tampil, konten split mulai aktif, dan filter dapat disusun 12 kolom.
- `lg`: grid berita dan beberapa detail berubah menjadi 8/4 atau 12 kolom.
- `xl`: tabel publikasi dan formulir admin berubah menjadi layout 7/5 kolom.
- Mobile memakai judul display 30px, headline 26px, satu kolom, padding horizontal 32px, dan navigasi utama disembunyikan.

## 8. Inventaris Halaman Sumber

| Berkas HTML | Berkas gambar | Tujuan |
|---|---|---|
| `beranda.html` | `beranda.png` | Beranda institusi, hero, berita, pengumuman, publikasi, fasilitas, dan footer |
| `daftar_detail_berita.html` | `daftar_detail_berita.png` | Daftar arsip dan detail berita |
| `dashboard_admin.html` | `dashboard_admin.png` | Dashboard ringkasan dan tabel publikasi terbaru |
| `detail_publikasi.html` | `detail_publikasi.png` | Detail publikasi, abstrak, peneliti, dan publikasi terkait |
| `form_publikasi.html` | `form_publikasi.png` | Tabel interaktif dan formulir kelola publikasi |
| `login_admin.html` | `login_admin.png` | Autentikasi konsol admin |
| `profil_peneliti.html` | `profil_peneliti.png` | Identitas, bidang riset, dan daftar publikasi peneliti |
| `publikasi_riset.html` | `publikasi_riset.png` | Pencarian, filter, daftar publikasi, dan pagination |
