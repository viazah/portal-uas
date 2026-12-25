Berdasarkan docs/PRD.md, buat migration, model, relasi, factory, dan seeder
untuk seluruh tabel di bagian Data, termasuk researchers dan publications.
- publications: published_year bertipe angka, is_published boolean, slug
  unik; index pada published_year dan researcher_id
- Seeder: minimal 6 peneliti dari beberapa program studi dan 20 publikasi
  dengan tahun (2021 sampai 2026) dan jenis yang bervariasi, serta data
  contoh untuk tabel lain
- Akun admin dari ADMIN_EMAIL dan ADMIN_PASSWORD, akun editor dari
  EDITOR_EMAIL dan EDITOR_PASSWORD di .env
- Kode harus berjalan di MySQL dan PostgreSQL.
