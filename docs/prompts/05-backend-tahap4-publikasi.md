Kerjakan modul khusus Publikasi dan Riset Dosen sesuai docs/PRD.md.
Admin:
- CRUD peneliti (hanya admin) dengan unggah foto lewat Storage
- CRUD publikasi (admin dan editor), peneliti dipilih dari daftar
- Form Request, paginasi, slug unik otomatis dari judul
Publik:
- /publikasi: daftar berpaginasi (9 per halaman), urut tahun terbaru
- Pencarian q: whereLike pada title, abstract, authors, dan nama peneliti
  (lewat relasi), tidak peka huruf besar-kecil, tanpa raw SQL
- Filter tahun, jenis, dan program studi (lewat peneliti), dapat digabung
  dengan q
- Paginasi mempertahankan query string (withQueryString)
- Validasi parameter pencarian dan filter di server
- /publikasi/{slug}, /peneliti, dan /peneliti/{slug} (dengan publikasinya)
- Hanya publikasi is_published = true yang tampil
- Beranda menampilkan 3 publikasi terbaru
Buat feature test: pencarian, filter tahun, kombinasi pencarian dan filter,
slug unik untuk judul sama, editor 403 pada peneliti, editor dapat membuat
publikasi.
Tampilkan rencana dulu.
