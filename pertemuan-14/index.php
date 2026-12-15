<?php
session_start();

require_once("fungsi.php");
require_once("koneksi.php");

// =====================================================
// P13: MENERIMA, MEMVALIDASI, DAN MENGAMBIL DATA EDIT
// =====================================================
$pesanEdit = "";
$dataEdit = null;

if (isset($_GET["id"])) {
    // Menerima parameter ID melalui GET.
    $idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";

    // Memvalidasi ID sebagai bilangan bulat positif.
    $idValid = filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
        // Mengambil satu record berdasarkan primary key.
        $sqlEdit = "SELECT * FROM tbl_kontak_2622500046 WHERE id = ?";
        $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

        if (!$stmtEdit) {
            $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
        } else {
            mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

            if (!mysqli_stmt_execute($stmtEdit)) {
                $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
            } else {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);

                if ($hasilEdit === false) {
                    $pesanEdit = "Hasil pengambilan data gagal dibaca.";
                } else {
                    $dataEdit = mysqli_fetch_assoc($hasilEdit);

                    if ($dataEdit === null) {
                        $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
                    } else {
                        $pesanEdit = "Data berhasil ditemukan.";
                    }

                    mysqli_free_result($hasilEdit);
                }
            }

            mysqli_stmt_close($stmtEdit);
        }
    }
}

// =====================================================
// P12/P14: Memproses formulir tambah dan edit.
// =====================================================
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Pemrosesan formulir
    }
    // P12: Mengambil pesan sementara dari session setelah redirect.
    $errors = $_SESSION["form_errors"] ?? [];
    $statusValidasi = $_SESSION["status_validasi"] ?? "";
    $oldInput = $_SESSION["old_input"] ?? [];
    $hasOldInput = isset($_SESSION["old_input"]);

    // P14
    $blokirForm = $_SESSION["blokir_form"] ?? false;
    // Menghapus data sementara agar hanya ditampilkan satu kali.
    unset($_SESSION["form_errors"]);
    unset($_SESSION["status_validasi"]);
    unset($_SESSION["old_input"]);
    // P14
    unset($_SESSION["blokir_form"]);
    // P14
    $aksiForm = is_string($_POST["aksi"] ?? null) ? $_POST["aksi"] : "";
    $idUpdate = null;
    // P14: Memastikan aksi formulir sesuai dengan operasi yang diizinkan.
    if (!in_array($aksiForm, ["tambah", "update"], true)) {
     $_SESSION["form_errors"] = ["Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."];
     $_SESSION["blokir_form"] = true;
     header("Location: index.php#contact");
     exit;
    }
    // P14: Memvalidasi primary key sebelum proses UPDATE.
     if ($aksiForm === "update") {
     $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
     $idUpdate = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
     if ($idUpdate === false) {
     $_SESSION["form_errors"] = ["ID data tidak valid. Perubahan tidak dapat disimpan."];
     $_SESSION["old_input"] = [];
     $_SESSION["blokir_form"] = true;
     header("Location: index.php#contact");
     exit;
     }
     }

      $_SESSION["old_input"] = $oldInput;
      unset($_SESSION["old_input"]);

     // Mengambil data teks dari formulir tambah maupun edit
     $nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
     $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
     $semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
     $tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
     $jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
     $prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
     $pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";

     // P14: Modif penentuan sumber nilai awal formulir.
     $nilaiForm = ($recordDitemukan && !$hasOldInput) ? $dataEdit : $oldInput;
     // P14: Modif mengubah data minat dari database menjadi larik.
     $minatForm = ($recordDitemukan && !$hasOldInput)
     ? array_map("trim", explode(",", $dataEdit["minat"]))
     : ($oldInput["minat"] ?? []);
   
    // Mengambil data checkbox.
    $minatInput = $_POST["minat"] ?? [];
    $minatValid = [];
    if (is_array($minatInput)) {
    foreach ($minatInput as $pilihan) {
    if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
    $minatValid[] = $pilihan;
    }
    }
   }
   $minatValid = array_values(array_unique($minatValid));

  // Validasi sisi peladen (diperbarui di P14).
if (strlen($nama) < 3 || strlen($nama) > 50) $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Alamat email tidak valid.";
$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) $errors[] = "Semester harus
berupa angka 1 sampai 14.";
$tanggalValid = false;
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
 $bagianTanggal = explode("-", $tanggal);
 $tanggalValid = checkdate((int) $bagianTanggal[1], (int) $bagianTanggal[2], (int) $bagianTanggal[0]);
}
if (!$tanggalValid) $errors[] = "Tanggal kunjungan tidak valid.";
if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) $errors[] = "Jenis pesan tidak valid.";
if (count($minatValid) === 0) $errors[] = "Pilih minimal satu topik yang diminati.";
if (!in_array($prodi, ["SI", "TI"], true)) $errors[] = "Program studi tidak valid.";
if ($pesan === "" || strlen($pesan) > 300) $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";

   // Menyimpan input untuk ditampilkan kembali jika validasi gagal.
$oldInput = [
 "nama" => $nama,
 "email" => $email,
 "semester" => $semesterForm,
 "tanggal" => $tanggal,
 "jenis_pesan" => $jenisPesan,
 "minat" => $minatValid,
 "prodi" => $prodi,
 "pesan" => $pesan
];

    if (count($errors) > 0) {
    // Menyimpan pesan kesalahan dan input lama ke session.
    $_SESSION["form_errors"] = $errors;
    $_SESSION["old_input"] = $oldInput;
    unset($_SESSION["status_validasi"]);
    } elseif ($aksiForm === "update") {
    // Proses UPDATE dikembangkan pada bagian G.
    // Memastikan primary key valid benar-benar menunjuk record yang ada.
    $sqlCek = "SELECT id FROM tbl_kontak_nim WHERE id = ?";
    $stmtCek = mysqli_prepare($koneksi, $sqlCek);
    $recordAda = false;

    if ($stmtCek) {
    mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);

    if (mysqli_stmt_execute($stmtCek)) {
    $hasilCek = mysqli_stmt_get_result($stmtCek);
    $recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;

    if ($hasilCek) mysqli_free_result($hasilCek);
     }

    mysqli_stmt_close($stmtCek);
    }

    if (!$recordAda) {
    $_SESSION["form_errors"] = ["Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa."];
    $_SESSION["old_input"] = $oldInput;
    } else {
    $minat = implode(", ", $minatValid);
    $sqlUpdate = "UPDATE tbl_kontak_nim SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan =
    ?, minat = ?, prodi = ?, pesan = ? WHERE id = ?";
    }
    $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);
    if ($stmtUpdate) {
     mysqli_stmt_bind_param(
        $stmtUpdate,
        "ssisssssi",
        $nama,
        $email,
        $semesterValid,
        $tanggal,
        $jenisPesan,
        $minat,    
        $prodi,
        $pesan,
        $idUpdate
        );
        
        if (mysqli_stmt_execute($stmtUpdate)) {
        $_SESSION["status_validasi"] = "Perubahan data berhasil disimpan.";
        unset($_SESSION["form_errors"], $_SESSION["old_input"]);
        } else {
        $_SESSION["form_errors"] = ["Perubahan data gagal disimpan ke database."];
        $_SESSION["old_input"] = $oldInput;
        }

        mysqli_stmt_close($stmtUpdate);
        } else {
        $_SESSION["form_errors"] = ["Kueri UPDATE gagal disiapkan."];
        $_SESSION["old_input"] = $oldInput;
        }
        } else {
        // Proses CREATE tetap dipertahankan.
        // Kode INSERT dari baseline P14 tetap berada di sini.
        }
        // Normalisasi pilihan checkbox menjadi satu teks.
        $minat = implode(", ", $minatValid);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
     …
    if (count($errors) > 0) {
    …
    } elseif ($aksiForm === "update") {
    …
    } else {
    …
    }
    // P14: PRG; pertahankan konteks edit jika proses UPDATE gagal.
    $updateGagal = ($aksiForm === "update" && count($_SESSION["form_errors"] ?? []) > 0);
    
    $tujuan = $updateGagal
    ? "index.php?id=" . $idUpdate . "#contact"
    : "index.php#contact";
    header("Location: " . $tujuan);
    exit;
    }

// Flash message dan old input hanya ditampilkan sekali setelah redirect.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];
unset($_SESSION["form_errors"], $_SESSION["status_validasi"], $_SESSION["old_input"]);

// P13: Menentukan mode formulir dan sumber nilai awal.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);
$nilaiForm = $recordDitemukan ? $dataEdit : $oldInput;

// Mengubah teks minat dari database menjadi larik untuk checkbox.
$minatForm = $recordDitemukan
    ? array_map("trim", explode(",", $dataEdit["minat"]))
    : ($oldInput["minat"] ?? []);

// =====================================================
// DATA PROFIL MAHASISWA (DIPERTAHANKAN DARI P11)
// =====================================================
$nim = "2622500046";
$namaMahasiswa = "Muhammad Ramadhani";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semesterMahasiswa = 1;
$ipk = 3.90;
$statusAktif = true;
$catatanTambahan = null;
$batasSemester = 8;
$sisaSemester = $batasSemester - $semesterMahasiswa;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "2622500046-stack";

$semesterValidProfil = $semesterMahasiswa >= 1 && $semesterMahasiswa <= $batasSemester;
$statusSemester = ($semesterValidProfil && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

if ($semesterMahasiswa < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semesterMahasiswa <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi === "SI") ? "Sistem Informasi" : (($programStudi === "TI") ? "Teknik Informatika" : "Lainnya");

switch ($programStudi) {
    case "SI":
        $fokusProgramStudi = "Sistem informasi dan proses bisnis";
        break;
    case "TI":
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;
    default:
        $fokusProgramStudi = "Belum ditentukan";
}

// =====================================================
// READ: MENAMPILKAN DATA KONTAK DARI DATABASE
// =====================================================
$sql = "SELECT * FROM tbl_kontak_2622500046 ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);
if (!$hasil) {
    die("Kueri SELECT gagal dijalankan. Periksa struktur tabel P12.");
}

$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
}
$jumlahKontak = count($dataKontak);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa - Muhammad Ramadhani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="header-top">
        <h1>Profil Mahasiswa</h1>
        <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka navigasi"
            aria-controls="navMenu" aria-expanded="false">&#9776;</button>
    </div>
    <nav>
        <ul id="navMenu">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#about">Tentang</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
    </nav>
</header>

<main>
    <section id="home">
        <h2>Selamat Datang</h2>
        <p>Halo, saya <strong><?= bersihkan($namaMahasiswa); ?></strong>. Saya sedang mempelajari mata kuliah
            <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong> pada tahun akademik
            <?= bersihkan($tahunAkademik); ?>.</p>
        <img src="img/foto-profil.jpeg" alt="Foto Profil Muhammad Ramadhani">
    </section>

    <section id="about">
        <h2>Tentang Saya</h2>
        <article>
            <h3>Profil Singkat</h3>
            <p>Nama: <?= bersihkan($namaMahasiswa); ?></p>
            <p>NIM: <?= bersihkan($nim); ?></p>
            <p>Program Studi: <?= bersihkan($namaProdi); ?></p>
            <p>Fokus Program Studi: <?= bersihkan($fokusProgramStudi); ?></p>
            <p>Status Mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
            <p>Semester: <?= bersihkan($semesterMahasiswa . " (" . $keteranganSemester . ")"); ?></p>
            <p>Sisa Semester: <?= bersihkan($sisaSemester); ?></p>
            <p>Pemeriksaan Semester: <?= bersihkan($statusSemester); ?></p>
            <p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
            <p>Catatan Tambahan: <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?></p>

            <h3>Target Belajar (Perulangan For)</h3>
            <ol>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <li>Target belajar ke-<?= $i; ?>:
                        <?php
                        switch ($i) {
                            case 1: echo "Memahami sintaks dasar PHP."; break;
                            case 2: echo "Menggunakan variabel dan konstanta."; break;
                            case 3: echo "Menerapkan operator dan percabangan."; break;
                            case 4: echo "Menggunakan perulangan for dan while."; break;
                            default: echo "Mengembangkan aplikasi web dengan database."; break;
                        }
                        ?>
                    </li>
                <?php endfor; ?>
            </ol>
            <h3>Teknologi Web yang Dipelajari</h3>
            <?php $teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"]; ?>
            <ul>
                <?php foreach ($teknologiWeb as $teknologi): ?>
                    <li><?= bersihkan($teknologi); ?></li>
                <?php endforeach; ?>
            </ul>
            <h3>Semester (Perulangan While)</h3>
            <ol>
                <?php $nomorSemester = 1; while ($nomorSemester <= 3): ?>
                    <li>Semester <?= $nomorSemester; ?></li>
                    <?php $nomorSemester++; ?>
                <?php endwhile; ?>
            </ol>
        </article>
    </section>

    <section id="contact">
        <h2>Kontak</h2>
        <p>Kunjungi <a target="_blank" rel="noopener noreferrer"
            href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">profil GitHub saya</a>.</p>

        <?php if (count($errors) > 0): ?>
            <ul class="form-feedback-error">
                <?php foreach ($errors as $error): ?>
                    <li><?= bersihkan($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php elseif ($statusValidasi !== ""): ?>
            <p class="form-feedback-success">
            <?= bersihkan($statusValidasi); ?>
        </p>
        <?php endif; ?>

        <?php if ($modeEdit && $recordDitemukan): ?>
        <button type="submit">Simpan Perubahan</button>
        <a href="index.php#contact">Batal</a>
        <?php elseif (!$modeEdit): ?>
        <button type="submit">Kirim</button>
        <button type="reset">Batal</button>
        <?php endif; ?>
        </div>
        <?php endif; ?>

        <h3 class="form-title"><?= $modeEdit ? "Formulir Edit Data Kontak" : "Formulir Tambah Data Kontak"; ?></h3>
        <form id="contactForm" class="js-contact-form"
            <?= $modeEdit ? 'data-validation="contact"' : '' ?>
            action="index.php" method="post" novalidate>

            <form id="contactForm" class="js-contact-form …
            <?php if ($modeEdit && $recordDitemukan): ?>
            <input type="hidden" name="aksi" value="update" />
            <input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>" />
            <?php elseif (!$modeEdit): ?>
            <input type="hidden" name="aksi" value="tambah" />
            <?php endif; ?>

            <p class="form-feedback" data-form-feedback aria-live="polite"></p>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input class="input-form" type="text" id="nama" name="nama"
                    placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" required
                    value="<?= bersihkan($nilaiForm["nama"] ?? ""); ?>">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input class="input-form" type="email" id="email" name="email"
                    placeholder="nama@email.com" required value="<?= bersihkan($nilaiForm["email"] ?? ""); ?>">
            </div>
            <div class="form-group">
                <label for="semester">Semester</label>
                <input class="input-form" type="number" id="semester" name="semester"
                    min="1" max="14" required value="<?= bersihkan($nilaiForm["semester"] ?? ""); ?>">
            </div>
            <div class="form-group">
                <label for="tanggal">Tanggal Kunjungan</label>
                <input class="input-form" type="date" id="tanggal" name="tanggal" required
                    value="<?= bersihkan($nilaiForm["tanggal"] ?? ""); ?>">
            </div>
            <div class="form-group">
                <p>Jenis Pesan</p>
                <input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan"
                    <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : ""; ?>>
                <label for="pertanyaan">Pertanyaan</label>
                <input type="radio" id="saran" name="jenis_pesan" value="saran"
                    <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : ""; ?>>
                <label for="saran">Saran</label>
            </div>
            <div class="form-group">
                <p>Topik yang Diminati</p>
                <input type="checkbox" id="minat-html" name="minat[]" value="HTML"
                    <?= in_array("HTML", $minatForm, true) ? "checked" : ""; ?>>
                <label for="minat-html">HTML</label>
                <input type="checkbox" id="minat-css" name="minat[]" value="CSS"
                    <?= in_array("CSS", $minatForm, true) ? "checked" : ""; ?>>
                <label for="minat-css">CSS</label>
            </div>
            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <select class="input-form" id="prodi" name="prodi" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : ""; ?>>Sistem Informasi</option>
                    <option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : ""; ?>>Teknik Informatika</option>
                </select>
            </div>
            <div class="form-group">
                <label for="pesan">Pesan</label>
                <textarea class="input-form" id="pesan" name="pesan" maxlength="300"
                    placeholder="Tulis pesan Anda" required><?= bersihkan($nilaiForm["pesan"] ?? ""); ?></textarea>
            </div>
            <?php if ($modeEdit): ?>
                <p class="edit-mode-notice">
                    Formulir edit sedang dalam tahap penyajian data.
                    Penyimpanan perubahan akan diterapkan pada P14.
                </p>
            <?php else: ?>
                <button type="submit">Kirim</button>
                <button type="reset">Batal</button>
            <?php endif; ?>
        </form>

        <article class="data-kontak" id="hasilKontak">
            <h3>Data Kontak dari Basis Data</h3>
            <p class="jumlah-data">Jumlah Data Kontak: <?= bersihkan($jumlahKontak); ?></p>
            <?php if ($jumlahKontak > 0): ?>
                <?php foreach ($dataKontak as $data): ?>
                    <section class="kontak-item">
                        <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
                        <p><a class="edit-link" href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a></p>
                        <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
                        <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
                        <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
                        <p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p>
                        <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
                        <p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p>
                        <p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
                        <p><strong>Pesan:</strong></p>
                        <div class="pesan-diterima"><?= nl2br(bersihkan($data["pesan"])); ?></div>
                    </section>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="data-kosong">Belum ada data kontak yang tersimpan di dalam basis data.</p>
            <?php endif; ?>
        </article>
    </section>
</main>

<footer>
    <p>&copy; <?= date("Y"); ?> <?= bersihkan($namaMahasiswa); ?> [<?= bersihkan($nim); ?>]</p>
</footer>
<script src="script.js"></script>
</body>
</html>
