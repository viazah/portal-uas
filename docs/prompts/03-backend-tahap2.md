Buat login, logout, dan role admin/editor dengan middleware dan Policy.
Tanpa registrasi publik. Batasi percobaan login (throttle).
- Admin: semua modul. Editor: hanya berita, pengumuman, dan publikasi.
- Pastikan phpunit.xml memakai SQLite memori (DB_CONNECTION=sqlite dan
  DB_DATABASE=:memory: aktif) agar test tidak menyentuh database asli.
Buat feature test: (1) editor mendapat 403 pada manajemen pengguna,
(2) tamu diarahkan ke login saat membuka admin, (3) admin berhasil login,
(4) login dibatasi setelah percobaan gagal berulang.
