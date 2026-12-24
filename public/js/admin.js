/**
 * Interaksi halaman admin Alas Pitu (tanpa library).
 * - [data-buka="#id"]  → membuka modal/lapisan dengan id tsb
 * - [data-tutup]       → menutup lapisan terdekat
 * - klik area gelap / tombol Esc → menutup
 * - pop-up dengan data-tutup-otomatis="ms" hilang sendiri
 */
document.addEventListener('DOMContentLoaded', () => {
    const buka = (lapisan) => lapisan && lapisan.classList.add('is-buka');
    const tutup = (lapisan) => lapisan && lapisan.classList.remove('is-buka');

    document.addEventListener('click', (e) => {
        const pembuka = e.target.closest('[data-buka]');
        if (pembuka) {
            e.preventDefault();
            buka(document.querySelector(pembuka.dataset.buka));
            return;
        }

        const penutup = e.target.closest('[data-tutup]');
        if (penutup) {
            tutup(penutup.closest('.lapisan'));
            return;
        }

        if (e.target.classList.contains('lapisan')) {
            tutup(e.target);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.lapisan.is-buka').forEach(tutup);
        }
    });

    document.querySelectorAll('[data-tutup-otomatis]').forEach((el) => {
        setTimeout(() => tutup(el), Number(el.dataset.tutupOtomatis) || 2500);
    });

    /* ---------- Toggle status: ubah teks Aktif / Nonaktif ---------- */
    document.querySelectorAll('[data-toggle-status]').forEach((input) => {
        const teks = document.querySelector(input.dataset.toggleStatus);
        const segarkan = () => { if (teks) teks.textContent = input.checked ? 'Aktif' : 'Nonaktif'; };
        input.addEventListener('change', segarkan);
        segarkan();
    });

    /* ---------- Format ribuan di input harga: 25000 → 25.000 ---------- */
    document.querySelectorAll('[data-format-rupiah]').forEach((input) => {
        const format = () => {
            const angka = input.value.replace(/\D/g, '');
            input.value = angka ? Number(angka).toLocaleString('id-ID') : '';
        };
        input.addEventListener('input', format);
        format();
    });

    /* ---------- Modal hapus: isi action form dan nama tiket ---------- */
    document.querySelectorAll('[data-hapus-url]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const modal = document.querySelector(tombol.dataset.buka);
            if (!modal) return;
            modal.querySelector('form').action = tombol.dataset.hapusUrl;
            const nama = modal.querySelector('[data-nama-hapus]');
            if (nama) nama.textContent = tombol.dataset.hapusNama || 'tiket ini';
        });
    });
});
