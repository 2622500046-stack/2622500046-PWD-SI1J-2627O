<?php
session_start();

require_once __DIR__ . "/fungsi.php";
require_once __DIR__ . "/koneksi.php";

// Pastikan variabel koneksi tersedia sebelum query dijalankan.
if (!isset($koneksi) || !($koneksi instanceof mysqli)) {
    die("Koneksi database belum tersedia. Periksa file koneksi.php dan pastikan variabelnya bernama $koneksi.");
}

// =====================================================
// P14: PEMROSESAN POST, VALIDASI, DAN UPDATE
// =====================================================
$pesanEdit = "";
$dataEdit = null;

// P13: Memilih satu record berdasarkan primary key melalui GET.
if (isset($_GET["id"])) {
    $idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";
    $idValid = filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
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
                    $pesanEdit = $dataEdit
                        ? "Data berhasil ditemukan."
                        : "Data dengan ID tersebut tidak ditemukan.";
                    mysqli_free_result($hasilEdit);
                }
            }
            mysqli_stmt_close($stmtEdit);
        }
    }
}

// P12/P14: Memproses formulir tambah dan edit melalui POST.
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // P14: Memeriksa aksi formulir.
    $aksiForm = is_string($_POST["aksi"] ?? null) ? $_POST["aksi"] : "";
    $idUpdate = null;

   // P15: menamnahkan aksi hapus
    if (!in_array($aksiForm, ["tambah", "update", "hapus"], true)) {
        $_SESSION["form_errors"] = ["Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."];
        $_SESSION["blokir_form"] = true;
        header("Location: index.php#contact");
        exit;
    }

    // P15: Memvalidasi primary key sebelum proses DELETE.
    if ($aksiForm === "hapus") {
    $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
    $idHapus = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

    if ($idHapus === false) {
    $_SESSION["form_errors"] = ["ID data tidak valid. Penghapusan tidak dapat dilakukan."];
    unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
    } else {
    $sqlDelete = "DELETE FROM tbl_kontak_nim WHERE id = ?";
    $stmtDelete = mysqli_prepare($koneksi, $sqlDelete);
    if (!$stmtDelete) {
    $_SESSION["form_errors"] = ["Kueri DELETE gagal disiapkan."];
    unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
    } else {
    mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);
    if (mysqli_stmt_execute($stmtDelete)) {}
    if (mysqli_stmt_affected_rows($stmtDelete) === 1) {
    $_SESSION["status_validasi"] = "Data berhasil dihapus.";
    unset($_SESSION["form_errors"], $_SESSION["old_input"]);
    } else {
    $_SESSION["form_errors"] = ["Data tidak ditemukan atau tidak ada data yang dihapus."];
    unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
    }
    } else {
    $_SESSION["form_errors"] = ["Penghapusan data gagal dijalankan."];
    unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
    }
    mysqli_stmt_close($stmtDelete);
    }

    header("Location: index.php#contact");
    exit;
    }

    // P14: Memvalidasi primary key sebelum proses UPDATE.
    if ($aksiForm === "update") {
        $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
        $idUpdate = filter_var(
            $idInput,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if ($idUpdate === false) {
            $_SESSION["form_errors"] = ["ID data tidak valid. Perubahan tidak dapat disimpan."];
            $_SESSION["old_input"] = [];
            $_SESSION["blokir_form"] = true;
            header("Location: index.php#contact");
            exit;
        }
    }

    // Mengambil data teks dari formulir tambah maupun edit.
    $nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
    $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
    $semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
    $tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
    $jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
    $prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
    $pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";

    // Checkbox hanya menerima pilihan HTML dan CSS.
    $minatInput = $_POST["minat"] ?? [];
    $minatValid = [];
    if (is_array($minatInput)) {
        foreach ($minatInput as $pilihan) {
            if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
                if (!in_array($pilihan, $minatValid, true)) {
                    $minatValid[] = $pilihan;
                }
            }
        }
    }

    // Validasi sisi peladen sesuai ketentuan modul P14.
    if (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Alamat email tidak valid.";
    }

    $semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
    if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
        $errors[] = "Semester harus berupa angka 1 sampai 14.";
    }

    $tanggalValid = false;
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $bagianTanggal = explode("-", $tanggal);
        $tanggalValid = checkdate(
            (int)$bagianTanggal[1],
            (int)$bagianTanggal[2],
            (int)$bagianTanggal[0]
        );
    }
    if (!$tanggalValid) {
        $errors[] = "Tanggal kunjungan tidak valid.";
    }

    if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
        $errors[] = "Jenis pesan tidak valid.";
    }
    if (count($minatValid) === 0) {
        $errors[] = "Pilih minimal satu topik yang diminati.";
    }
    if (!in_array($prodi, ["SI", "TI"], true)) {
        $errors[] = "Program studi tidak valid.";
    }
    if ($pesan === "" || strlen($pesan) > 300) {
        $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
    }

    // Menyusun nilai masukan untuk pemertahanan ketika proses gagal.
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
        $_SESSION["form_errors"] = $errors;
        $_SESSION["old_input"] = $oldInput;
        unset($_SESSION["status_validasi"]);
    } elseif ($aksiForm === "update") {
        // G.1: Memastikan record berdasarkan primary key benar-benar tersedia.
        $sqlCek = "SELECT id FROM tbl_kontak_2622500046 WHERE id = ?";
        $stmtCek = mysqli_prepare($koneksi, $sqlCek);
        $recordAda = false;

        if ($stmtCek) {
            mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
            if (mysqli_stmt_execute($stmtCek)) {
                $hasilCek = mysqli_stmt_get_result($stmtCek);
                $recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;
                if ($hasilCek) {
                    mysqli_free_result($hasilCek);
                }
            }
            mysqli_stmt_close($stmtCek);
        }

        if (!$recordAda) {
            $_SESSION["form_errors"] = ["Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa."];
            $_SESSION["old_input"] = $oldInput;
        } else {
            $minat = implode(", ", $minatValid);
            $sqlUpdate = "UPDATE tbl_kontak_2622500046
                SET nama = ?, email = ?, semester = ?, tanggal = ?,
                    jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
                WHERE id = ?";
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
        }
    } else {
        // CREATE dari P13 dipertahankan.
        $minat = implode(", ", $minatValid);
        $sqlInsert = "INSERT INTO tbl_kontak_2622500046
            (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sqlInsert);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssisssss",
                $nama,
                $email,
                $semesterValid,
                $tanggal,
                $jenisPesan,
                $minat,
                $prodi,
                $pesan
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["status_validasi"] = "Data berhasil disimpan ke database.";
                unset($_SESSION["form_errors"], $_SESSION["old_input"]);
            } else {
                $_SESSION["form_errors"] = ["Data gagal disimpan ke database."];
                $_SESSION["old_input"] = $oldInput;
                unset($_SESSION["status_validasi"]);
            }
            mysqli_stmt_close($stmt);
        } else {
            $_SESSION["form_errors"] = ["Kueri penyimpanan data gagal disiapkan."];
            $_SESSION["old_input"] = $oldInput;
            unset($_SESSION["status_validasi"]);
        }
    }

    // H.2: PRG; pertahankan konteks edit jika proses UPDATE gagal.
    $updateGagal = ($aksiForm === "update" && count($_SESSION["form_errors"] ?? []) > 0);
    $tujuan = $updateGagal
        ? "index.php?id=" . $idUpdate . "#contact"
        : "index.php#contact";
    header("Location: " . $tujuan);
    exit;
}

// Menghapus data sementara agar hanya ditampilkan satu kali.
unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
$oldInput = $_SESSION["old_input"] ?? [];
$hasOldInput = isset($_SESSION["old_input"]);
$blokirForm = $_SESSION["blokir_form"] ?? false;

unset(
    $_SESSION["form_errors"],
    $_SESSION["status_validasi"],
    $_SESSION["old_input"],
    $_SESSION["blokir_form"]
);

// P14: Sumber nilai formulir dipilih sesuai kondisi.
// Nilai session lebih diprioritaskan ketika validasi atau UPDATE gagal.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);
$nilaiForm = $hasOldInput ? $oldInput : ($recordDitemukan ? $dataEdit : []);

$minatForm = $hasOldInput
    ? ($oldInput["minat"] ?? [])
    : ($recordDitemukan
        ? array_map("trim", explode(",", $dataEdit["minat"]))
        : []);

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
            <p class="form-feedback-success"><?= bersihkan($statusValidasi); ?></p>
        <?php endif; ?>

        <?php if ($modeEdit): ?>
            <div class="edit-mode-notice">
                <strong>Mode Edit - P14</strong>
                <?php if ($pesanEdit !== ""): ?>
                    <p><?= bersihkan($pesanEdit); ?></p>
                <?php endif; ?>
                <?php if ($recordDitemukan): ?>
                    <p>Data kontak ditemukan. Silakan ubah data lalu pilih Simpan Perubahan.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <h3 class="form-title"><?= $modeEdit ? "Formulir Edit Data Kontak" : "Formulir Tambah Data Kontak"; ?></h3>
        <?php if (!$blokirForm): ?>
        <form id="contactForm" class="js-contact-form"
            data-validation="contact" action="index.php" method="post" novalidate>
            <?php if ($modeEdit && $recordDitemukan): ?>
                <input type="hidden" name="aksi" value="update">
                <input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>">
            <?php elseif (!$modeEdit): ?>
                <input type="hidden" name="aksi" value="tambah">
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
            <?php if ($modeEdit && $recordDitemukan): ?>
                <button type="submit">Simpan Perubahan</button>
                <a class="cancel-link" href="index.php#contact">Batal</a>
            <?php elseif (!$modeEdit): ?>
                <button type="submit">Kirim</button>
                <button type="reset">Batal</button>
            <?php endif; ?>
        </form>
        <?php endif; ?>

        <article class="data-kontak" id="hasilKontak">
            <h3>Data Kontak dari Basis Data</h3>
            <p class="jumlah-data">Jumlah Data Kontak: <?= bersihkan($jumlahKontak); ?></p>
            <?php if ($jumlahKontak > 0): ?>
            <!-- Perulangan foreach untuk menampilkan data kontak. -->
                
            <?php foreach ($dataKontak as $data): ?>
            <section>
            <!-- P13/P15-->
            <div class="aksi-data">
            <a class="btn-edit" href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a>
            <form action="index.php" method="post"
            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');') ">
            <input type="hidden" name="aksi" value="hapus" />
            <input type="hidden" name="id" value="<?= bersihkan($data["id"]); ?>" />
            <button class="btn-delete" type="submit">Delete</button>
        </form>
    </div>
            <!-- Data kontak ditampilkan di sini -->    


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
