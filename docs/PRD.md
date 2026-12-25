# PRD Portal Institusi Institut Teknologi

## 1. Latar belakang dan tujuan
Portal profil resmi Institut Teknologi sebagai pusat informasi,
yang kontennya dikelola admin. Portal memuat modul khusus Publikasi dan
Riset Dosen agar karya ilmiah dosen mudah dicari publik.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra, peneliti lain
- Editor: mengelola berita, pengumuman, dan publikasi
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan pimpinan, berita, pengumuman, publikasi
terbaru, testimoni), profil (visi-misi), program studi, fasilitas, detail
dan pencarian berita, footer berisi tautan sistem informasi.
Modul khusus:
- Halaman Publikasi: daftar berpaginasi, pencarian kata kunci (judul,
  abstrak, penulis, nama peneliti), filter tahun, jenis, dan program studi
- Detail publikasi: judul, penulis, abstrak, tahun, jenis, tempat terbit,
  tautan DOI atau sumber, dan profil singkat peneliti
- Halaman Peneliti: daftar dosen peneliti dan profil beserta publikasinya

## 4. Fitur admin
Login, dashboard (ringkasan jumlah konten), CRUD: hero slider, sambutan,
visi-misi, berita, pengumuman, program studi, fasilitas, testimoni,
tautan, pengguna, peneliti, publikasi.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita, pengumuman, dan publikasi.
Editor ditolak (403) pada pengguna, peneliti, dan modul lainnya.

## 6. Data
users, posts, pages, study_programs, facilities, hero_slides,
testimonials, site_links, researchers, publications
- researchers: study_program_id, name, slug, nidn, position, email,
  photo, bio, research_interests
- publications: researcher_id, title, slug, authors, type, abstract,
  published_year, venue, doi_url, is_published
- type berisi: jurnal, prosiding, buku, lainnya
- Relasi: satu program studi memiliki banyak peneliti, satu peneliti
  memiliki banyak publikasi

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik
(berita, peneliti, publikasi), pencarian tidak peka huruf besar-kecil.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal).
Kode harus portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL.
Versi online: PostgreSQL (Supabase), Supabase Storage, Vercel.

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran, unggah berkas PDF publikasi (cukup tautan
DOI atau sumber), sitasi otomatis.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Editor ditolak (403) saat membuka manajemen pengguna dan peneliti
- Pencarian "kata" hanya menampilkan publikasi yang judul, abstrak,
  penulis, atau nama penelitinya memuat kata itu, tanpa peduli huruf besar
- Filter tahun, jenis, dan program studi dapat digabung dengan pencarian
  dan tetap berlaku saat pindah halaman
- Profil peneliti menampilkan publikasi miliknya
- Dua publikasi berjudul sama mendapat slug berbeda
- Tampilan rapi pada lebar 360 px dan 1366 px
- Minimal 5 feature test lulus
