// Navigasi responsif.
const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");

if (navToggle && navMenu) {
    navToggle.addEventListener("click", () => {
        const isOpen = navMenu.classList.toggle("nav-open");
        navToggle.setAttribute("aria-expanded", String(isOpen));
        navToggle.setAttribute("aria-label", isOpen ? "Tutup navigasi" : "Buka navigasi");
    });

    navMenu.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
            navMenu.classList.remove("nav-open");
            navToggle.setAttribute("aria-expanded", "false");
            navToggle.setAttribute("aria-label", "Buka navigasi");
        });
    });
}

// Validasi sisi browser; validasi PHP tetap menjadi pemeriksaan utama.
document.querySelectorAll('form[data-validation="contact"]').forEach((form) => {
    const feedback = form.querySelector("[data-form-feedback]");
    const get = (name) => form.elements.namedItem(name);

    form.addEventListener("submit", (event) => {
        const nama = get("nama").value.trim();
        const email = get("email").value.trim();
        const semesterInput = get("semester");
        const semester = Number(semesterInput.value);
        const tanggal = get("tanggal").value;
        const prodi = get("prodi").value;
        const pesan = get("pesan").value.trim();
        const jenisPesan = form.querySelector('input[name="jenis_pesan"]:checked');
        const minat = form.querySelectorAll('input[name="minat[]"]:checked');

        const gagal = (message) => {
            event.preventDefault();
            if (feedback) {
                feedback.textContent = message;
                feedback.className = "form-feedback form-feedback-error";
            }
        };

        if (feedback) {
            feedback.textContent = "";
            feedback.className = "form-feedback";
        }
        if (nama.length < 3 || nama.length > 50) return gagal("Nama harus diisi 3 sampai 50 karakter.");
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return gagal("Masukkan alamat email yang valid.");
        if (semesterInput.value.trim() === "" || !Number.isInteger(semester) || semester < 1 || semester > 14)
            return gagal("Semester harus diisi dengan angka 1 sampai 14.");
        if (!tanggal) return gagal("Tanggal kunjungan harus diisi.");
        if (!jenisPesan) return gagal("Pilih jenis pesan.");
        if (minat.length === 0) return gagal("Pilih minimal satu topik yang diminati.");
        if (!prodi) return gagal("Pilih program studi.");
        if (pesan.length === 0 || pesan.length > 300) return gagal("Pesan harus diisi dan maksimal 300 karakter.");
        // Jika lolos, browser mengirim POST ke PHP. PHP melakukan validasi ulang lalu PRG.
    });

    form.addEventListener("reset", () => {
        if (feedback) {
            feedback.textContent = "";
            feedback.className = "form-feedback";
        }
    });
});
