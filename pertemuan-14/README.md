# PWD – Pertemuan 14 (UPDATE II)
## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan - 14/`
- Baseline: Kode final P13
## Ruang Lingkup P14
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_nim`.
Ruang lingkup pengembangan meliputi:
1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.
Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan
P14.
## Catatan Tahapan Pengembangan
**Tahap A – Pendahuluan**
- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: Validasi dan penyimpanan perubahan data.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.
## B.1 Pemeriksaan Artefak P13
- Direktori sumber: `pertemuan - 13/`
- Status aplikasi: [Dapat dijalankan/Tidak dapat dijalankan]
- Tampilan profil dan navigasi: [Berfungsi/Tidak berfungsi]
- Fitur READ: [Data berhasil ditampilkan/Tidak berhasil ditampilkan]
- Formulir edit: [Data record berhasil ditampilkan/Tidak berhasil ditampilkan]
- Fitur CREATE: [Berhasil/Tidak berhasil]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual aplikasi P13, termasuk kondisi daftar data, formulir edit, dan
formulir tambah.]
**Status pemeriksaan:** [Berhasil/Belum berhasil]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
**Lokasi direktori proyek:**
`C: \ laragon \ www\ pwd\ [direktori - proyek] \ pertemuan - 14 \ `
**Hasil pemeriksaan struktur direktori:**
- `index.php`: [Tersedia/Tidak tersedia]
- `fungsi.php`: [Tersedia/Tidak tersedia]
- `koneksi.php`: [Tersedia/Tidak tersedia]
- `script.js`: [Tersedia /Tidak tersedia]
- `style.css`: [Tersedia/Tidak tersedia]
- `README.md`: [Tersedia/Tidak tersedia]
- `database p13.sql`: [Tersedia/Tidak tersedia]
- Direktori `img/` dan berkas `foto - profil.jpg`: [Tersedia/Tidak tersedia]
**Hasil pemeriksaan layanan:**
- Apache: [Berjalan/Tidak berjalan]
- MySQL: [Berjalan/Tidak berjalan]
**Alamat aplikasi P14:**
`http://localhost/pwd/[direktori - proyek]/pertemuan - 14/`
**Hasil pengujian aplikasi:**
- Halaman utama: [Dapat diakses/Tidak dapat diakses]
- Tampilan profil dan navigasi: [Sesuai/Tidak sesuai]
- Penyajian data kontak: [Data berhasil ditampilkan/Data tidak berhasil ditampilkan]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual struktur direktori, layanan, dan akses aplikasi.]
**Status pemeriksaan:** [Berhasil/Belum berhasil]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: `db_pwd_nim`
- Nama tabel: `tbl_kontak_nim`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: [Ya/Tidak]
- Jumlah record saat pemeriksaan: [Isi jumlah aktual]
- Record yang tersedia untuk pengujian: [Isi ID aktual]
**Hasil pemeriksaan:**
- Basis data tersedia: [Ya/Tidak]
- Tabel kontak tersedia: [Ya/Tidak]
- Struktur atribut sesuai: [Ya/Tidak]
- Primary key dan `AUTO_INCREMENT` sesuai: [Ya/Tidak]
- Record kontak tersedia : [Ya/Tidak]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual basis data, struktur tabel, dan record yang tersedia.]
**Status pemeriksaan:** [Berhasil/Belum berhasil]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data
Materi yang telah dipelajari:
1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post - Redirect - Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.
**Hasil pemahaman:**
[Tuliskan ringkasan pemahaman mengenai alur UPDATE P14 dan hubungan setiap tahap pemrosesan.]
**Status pembelajaran:** [Selesai/Belum selesai]
**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur
pengembangan P14.
## D.1 Pemeriksaan Struktur Formulir Edit
- Berkas yang diperiksa: `index.php`
- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: [Ditemukan /Tidak ditemukan]
- Data lama pada formulir edit: [Ditampilkan/Tidak ditampilkan]
- Tombol formulir tambah: [Tersedia/Tidak tersedia]
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan struktur formulir pada  mode tambah dan edit.]
**Status pemeriksaan:** [Selesai/Belum selesai]
## D.2 Mengaktifkan Pengiriman Formulir Edit
- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: [Sudah dihapus/Belum dihapus]
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode setelah atribut pencegah pengiriman dihapus.]
**Status:** [Selesai/Belum selesai]
**Catatan:** Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key akan ditambahkan
pada tahap berikutnya.
## D.3 Menambahkan Aksi Formulir dan Primary Key
- Berkas: `index.php`
- Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form - feedback`.
- Input tersembunyi `aksi`: [Sudah ditambahkan/Belum ditambahkan]
- Input tersembunyi `id` pada mode edit: [Sudah ditambahkan/Belum ditambahkan]
**Hasil pemeriksaan formulir edit:**
- Nilai `aksi`: [update/Tidak sesuai]
- Nilai `id`: [Isi ID record yang diperiksa]
**Hasil pemeriksaan formulir tambah:**
- Nilai `aksi`: [tambah/Tidak sesuai]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[ Tuliskan kendala yang ditemukan atau "Tidak ada".]
## D.4 Pemisahan Tombol Formulir Tambah dan Edit
**Hasil pemeriksaan formulir tambah:**
- Tombol Kirim: [Ditampilkan/Tidak ditampilkan]
- Tombol Batal: [Ditampilkan/Tidak ditampilkan]
**Hasil pemeriksaan formulir edit:**
- Tombol Simpan Perubahan: [Ditampilkan/Tidak ditampilkan]
- Tautan Batal: [Ditampilkan/Tidak ditampilkan]
- Tujuan tautan Batal: [Sesuai/Tidak sesuai]
**Hasil pemeriksaan record tidak ditemukan:**
- Tombol pengiriman formulir: [Tidak ditampilkan/Masih ditampilkan]
**Catatan hasil pengujian:**
[Tuliskan hasil aktual pemeriksaan mode tambah dan edit.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## E.1 Pemeriksaan Metode Permintaan
- Berkas: `index.php`
- Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"`
- Kondisi pemeriksaan: [Tetap tersedia/Tidak tersedia]
- Posisi pemeriksaan: Sebelum pemrosesan data formulir.
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode.]
**Status:** [Selesai/Belum selesai]
## E.2 Pemeriksaan Aksi Formulir
- Berkas: `index.php`
- Variabel aksi: `$aksiForm`
- Nilai yang diizinkan: `tambah` dan `update`
- Pemeriksaan menggunakan: `in_array()`
- Penanganan aksi tidak valid: Session, redirect, dan `exit`.
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan penempatan kode dan kesesuaian nilai aksi dengan hidden input
formulir.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## E.3 Validasi Primary Key
- Berkas: `index.php`
- Variabel masukan: `$idInput`
- Variabel hasil validasi: `$idUpdate`
- Sumber nilai: `$_POST["id"]`
- Fungsi validasi: `FILTER_VALIDATE_INT`
- Batas minimum: `1`
- Penanganan primary key tidak valid: Session, redirect, dan `exit`.
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode dan posisi validasi primary key.]
**Status:** [Selesai/Belum selesai]
## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid
**Hasil pemeriksaan kode:**
- Aksi formulir tidak valid: [Ditangani/Belum ditangani]
- Primary key tidak valid: [Ditangani/Belum ditangani]
- Pesan kesalahan disimpan melalui session: [Ya/Tidak]
- Redirect dilakukan: [Ya/Tidak]
- Pemrosesan dihentikan menggunakan `exit`: [Ya/Tidak]
- Urutan pemeriksaan: [Sesuai/Belum sesuai]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual terhadap struktur blok POST.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## F.1 Pengambilan Data Masukan Formulir
- Berkas: `index.php`
- Sumber data: `$_POST`
- Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan.
- Data checkbox: `minat`
- Pemeriksaan tipe data: `is_string()` dan `is_array()`
- Pembatasan pilihan checkbox: `HTML` dan `CSS`
- Penghapusan pilihan ganda: `array_unique()`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode pengambilan data formulir.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## F.2 Normalisasi Data Masukan
- Normalisasi teks: `trim()`
- Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS`
- Penghapusan duplikasi: `array_unique()`
- Penyusunan ulang indeks: `array_values()`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode normalisasi data.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## F.3 Validasi Data Masukan
Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis
pesan, minat, program studi, dan pesan.
**Hasil pemeriksaan aktual:**
- Nama: [Sesuai/Belum sesuai]
- Email: [Sesuai/Belum sesuai]
- Semester: [Sesuai/Belum sesuai]
- Tanggal: [Sesuai/Belum sesuai]
- Jenis pesan: [Sesuai/Belum sesuai]
- Minat: [Sesuai/Belum sesuai]
- Program studi: [Sesuai/Belum sesuai]
- Pesan: [Sesuai/Belum sesuai]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## F.4 Penyusunan Nilai Masukan
- Nama larik: `$oldInput`
- Jumlah elemen: 8
- Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kelengkapan elemen larik `$oldInput`.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## F.5 Penanganan Kesalahan Validasi
- Pemeriksaan kesalahan: `count($errors) > 0`
- Session pesan kesalahan: `$_SESSION["form_errors"]`
- Session nilai masukan: `$_SESSION["old_input"]`
- Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])`
- Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan struktur percabangan dan penyimpanan data ke session.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## G.1 Pemeriksaan Keberadaan Record
- Berkas: `index.php`
- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_nim`
- Kondisi pencarian: `WHERE id = ?`
- Variabel statement: `$stmtCek`
- Variabel hasil pemeriksaan: `$recordAda'
- Parameter: `$idUpdate'
- Tipe parameter: `i`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode SELECT dan pengikatan primary key.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## G.2 Penyusunan Kueri UPDATE
- Nama tabel: `tbl_kontak_nim`
- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)'
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kueri UPDATE dan kesesuaian atributnya dengan struktur tabel.]
**Status:** [Selesai/Belum selesai]
## G.3 Persiapan Kueri UPDATE
- Fungsi: `mysqli_prepare()`
- Koneksi: `$koneksi`
- Kueri: `$sqlUpdate`
- Variabel statement: `$stmtUpdate`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kode persiapan statement.]
**Status:** [Selesai/Belum selesai]
## G.4 Pengikatan Parameter UPDATE
- Fungsi: `mysqli_stmt_bind_param()`
- Statement: `$stmtUpdate`
- String tipe: `ssisssssi`
- Jumlah parameter: 9
- Primary key: `$idUpdate`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan jumlah placeholder, urutan variabel, dan tipe parameter.]
**Status:** [Selesai/Belum selesai]
## G.5 Eksekusi Kueri UPDATE
- Fungsi eksekusi: `mysqli_stmt_execute()`
- Statement: `$stmtUpdate`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Pemertahanan nilai masukan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan struktur eksekusi dan penanganan hasil UPDATE.]
**Status:** [Selesai/Belum selesai]
## G.6 Penanganan Hasil dan Kegagalan UPDATE
**Hasil pemeriksaan kode:**
- Record tidak ditemukan atau tidak dapat diperiksa: [Ditangani/Belum ditangani]
- Kueri UPDATE gagal disiapkan: [Ditangani/Belum ditangani]
- Eksekusi UPDATE gagal: [Ditangani/Belum ditangani]
- Eksekusi UPDATE berhasil: [Ditangani/Belum ditangani]
- Nilai masukan dipertahankan ketika gagal: [Ya/Tidak]
- Statement ditutup: [Ya/Tidak]
- Kode CREATE P13 tetap dipertahankan: [Ya/Tidak]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual struktur cabang UPDATE dan CREATE.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## H.1 Memahami Pola PRG
- Metode pengiriman formulir: POST
- Metode setelah redirect: GET
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
- Penyimpanan pesan sementara: Session
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan alur POST, redirect, dan GET pada kode.]
**Status:** [Selesai/Belum selesai]
## H.2 Penentuan Tujuan Redirect
- Variabel pemeriksaan: `$updateGagal`
- Kondisi: Aksi `update` dan terdapat pesan kesalahan.
- Tujuan ketika UPDATE gagal: `index.php?id={id}#contact`
- Tujuan ketika UPDATE berhasil: `index.php#contact`
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
**Hasil pemeriksaan aktual:**
[Tuliskan hasil pemeriksaan kondisi dan tujuan redirect pada kode.]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## H.3 Pemertahanan Konteks Edit
**Hasil pemeriksaan kode:**
- Kondisi kegagalan UPDATE: [Sesuai/Belum sesuai]
- Primary key disertakan pada tujuan redirect ketika gagal: [Ya/Tidak]
- Tujuan redirect ketika gagal: `index.php?id={id}#contact`
- Tujuan redirect ketika berhasil: `index.php#contact`
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual terhadap kondisi redirect.]
**Status:** [Selesai/Belum selesai]
## H.4 Penampilan Flash Message
- Variabel pesan kesalahan: `$errors`
- Variabel pesan keberhasilan: `$statusValidasi`
- Tampilan pesan kesalahan: `form - feedback - error`
- Tampilan pesan keberhasilan: `form - feedback - success`
- Fungsi penanganan keluaran: `bersihkan()`
**Hasil pemeriksaan aktual:**
- Pesan kesalahan: [Tersedia/Belum tersedia]
- Pesan keberhasilan: [Tersedia/Belum tersedia]
- Posisi pesan: [Sebelum formulir/Salah posisi]
**Status:** [Selesai/Belum selesai]
## H.5 Pengelolaan Flash Message dan Session
**Hasil pemeriksaan aktual:**
- Pengambilan `form_errors`: [Sesuai/Belum sesuai]
- Pengambilan `status_validasi`: [Sesuai/Belum sesuai]
- Pengambilan `old_input`: [Sesuai/Belum sesuai]
- Pemeriksaan `hasOldInput`: [Sesuai/Belum sesuai]
- Pengambilan `blokir_form`: [Sesuai/Belum sesuai]
- Penghapusan session setelah diambil: [Sesuai/Belum sesuai]
**Status:** [Selesai/Belum selesai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## I.1 Penyimpanan Nilai Masukan ke Session
**Hasil pemeriksaan kode:**
- Validasi gagal: [Tersedia/Tidak tersedia]
- Record tidak ditemukan: [Tersedia/Tidak tersedia]
- Kueri UPDATE gagal disiapkan: [Tersedia/Tidak tersedia]
- Eksekusi UPDATE gagal: [Tersedia/Tidak tersedia]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual terhadap penyimpanan $oldInput ke dalam session.]
**Status pemeriksaan:** [Sesuai/Belum sesuai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## I.2 Pengambilan Nilai Masukan dari Session
**Hasil pemeriksaan kode:**
- Pengambilan `$oldInput`: [Sesuai/Belum sesuai]
- Deklarasi `$hasOldInput`: [Sesuai/Belum sesuai]
- Penghapusan `$_SESSION["old_input"]`: [Sesuai/Belum sesuai]
- Urutan penempatan kode: [Sesuai/Belum sesuai]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual.]
**Status pemeriksaan:** [Sesuai/Belum sesuai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
## I.3 Penentuan Sumber Nilai Formulir
**Hasil pemeriksaan kode:**
- `$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input:
[Sesuai/Belum sesuai]
- `$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: [Sesuai/Belum sesuai]
- `$minatForm` menggunakan sumber nilai yang sesuai: [Sesuai/Belum sesuai]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual terhadap penentuan sumber nilai formulir.]
**Status pemeriksaan:** [Sesuai/Belum sesuai]
**Catatan kendala:**
[Tuliskan kendala yang ditemukan atau "Tidak ada".]
