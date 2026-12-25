# Aturan proyek
Peran: kamu pengembang Laravel senior.
Sumber kebenaran: docs/PRD.md. Jangan menambah fitur di luar PRD.
Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL.
Modul khusus: Publikasi dan Riset Dosen (tabel researchers, publications).
Aturan:
- Gunakan Eloquent, migration, seeder, Form Request, dan Policy.
- Hindari raw SQL dan fungsi khusus MySQL. Pencarian memakai whereLike.
- Jangan menulis kredensial di kode; gunakan .env.
- Role: admin (semua modul), editor (berita, pengumuman, publikasi).
- Test tidak boleh memakai database MySQL atau PostgreSQL asli; pakai
  SQLite memori.
- Beri komentar singkat berbahasa Indonesia pada kode penting (query
  pencarian, Policy, Form Request).
- Kerjakan per tahap. Sebelum mengubah kode, tampilkan rencana.
- Setelah selesai, jalankan pengujian dan laporkan berkas yang berubah.
