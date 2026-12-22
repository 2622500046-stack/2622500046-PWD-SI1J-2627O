# PWD – Pertemuan 15 (DELETE melalui POST dan Integrasi CRUD)
## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 15
- Topik: CRUD – DELETE melalui POST dan Persiapan UAS
- Direktori pengembangan: `pertemuan - 15/`
- Baseline: Kode final P14
## Ruang Lingkup P15
Pengembangan P15 melanjutkan aplikasi P14 dengan menambahkan operasi DELETE pada tabel
`tbl_kontak_nim` serta mengintegrasikan operasi CRUD.
Ruang lingkup pengembangan meliputi:
1. Penambahan formulir Delete pada halaman READ.
2. Pengiriman permintaan penghapusan menggunakan metode POST setelah konfirmasi pengguna.
3. Pemeriksaan metode HTTP dan validasi *primary key* .
4. Eksekusi DELETE menggunakan MySQLi *Prepared Statement* dengan kondisi WHERE berdasarkan
*primary key* .
5. Penerapan PRG dan *flash message* berbasis session.
6. Integrasi dan pengujian CREATE, READ, UPDATE, dan DELETE pada satu tabel.
7. Identifikasi dan perbaikan galat serta pembaruan dokumentasi.
8. Pengelolaan perkembangan kode menggunakan Git/GitHub.
Operasi CREATE, READ, dan UPDATE dari P14 tetap dipertahankan. Pengelolaan data lebih dari satu
tabel tidak termasuk dalam pembahasan P15.
## Catatan Tahapan Pengembangan
### Tahap A – Pendahuluan
- Posisi P15: Melanjutkan aplikasi P14 dengan menambahkan operasi DELETE dan mengintegrasikan
CRUD.
- Fokus pengembangan: Penghapusan data melalui POST dan integrasi CRUD pada satu tabel.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.
## B.1 Pemeriksaan Artefak P14
- Direktori sumber: `pertemuan - 14/`
- Status aplikasi: [Dapat dijalankan/Tidak dapat dijalankan]
- Fitur READ: [Data berhasil ditampilkan/Tidak berhasil ditampilkan]
- Fitur CREATE: [Berhasil/Tidak berhasil]
- Fitur UPDATE: [Berhasil/Tidak berhasil]
- Fitur DELETE: Belum tersedia pada baseline P14.
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual aplikasi P14.]
**Status pemeriksaan:** [Berhasil/Belum berhasil]
**Catatan kendala:** [Tuliskan kendala yang ditemukan atau "Tidak ada".]