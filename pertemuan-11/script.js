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

// Validasi formulir kontak (sesuai alur modul P11).
const contactForms = document.querySelectorAll('form[data-validation="contact"]');

contactForms.forEach((contactForm) => {
    const feedback = contactForm.querySelector("[data-form-feedback]");
    const ambilInput = (nama) => contactForm.elements.namedItem(nama);

    contactForm.addEventListener("submit", (event) => {
        event.preventDefault();

        const nama = ambilInput("nama").value.trim();
        const email = ambilInput("email").value.trim();
        const semesterInput = ambilInput("semester");
        const semester = Number(semesterInput.value);
        const tanggal = ambilInput("tanggal").value;
        const prodi = ambilInput("prodi").value;
        const pesan = ambilInput("pesan").value.trim();
        const jenisPesan = contactForm.querySelector('input[name="jenis_pesan"]:checked');
        const topik = contactForm.querySelectorAll('input[name="minat[]"]:checked');

        const gagal = (teks) => {
            if (feedback) {
                feedback.textContent = teks;
                feedback.className = "form-feedback form-feedback-error";
            }
        };

        if (feedback) {
            feedback.textContent = "";
            feedback.className = "form-feedback";
        }

        if (nama.length < 3 || nama.length > 50) {
            gagal("Nama lengkap harus diisi 3 sampai 50 karakter."); return;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            gagal("Masukkan alamat email yang valid."); return;
        }
        if (semesterInput.value.trim() === "" || !Number.isInteger(semester) ||
            semester < 1 || semester > 14) {
            gagal("Semester harus diisi dengan angka 1 sampai 14."); return;
        }
        if (!tanggal) { gagal("Tanggal kunjungan harus diisi."); return; }
        if (!jenisPesan) { gagal("Pilih jenis pesan."); return; }
        if (topik.length === 0) { gagal("Pilih minimal satu topik yang diminati."); return; }
        if (!prodi) { gagal("Pilih program studi."); return; }
        if (pesan.length === 0 || pesan.length > 300) {
            gagal("Pesan harus diisi dan maksimal 300 karakter."); return;
        }

        if (feedback) {
            feedback.textContent = "Form berhasil divalidasi. (P11 belum menyimpan formulir ke MySQL.)";
            feedback.className = "form-feedback form-feedback-success";
        }
    });

    contactForm.addEventListener("reset", () => {
        if (feedback) {
            feedback.textContent = "";
            feedback.className = "form-feedback";
        }
    });

    contactForm.addEventListener("input", () => {
        if (feedback) {
            feedback.textContent = "";
            feedback.className = "form-feedback";
        }
    });
});
