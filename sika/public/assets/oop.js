const daftar = document.querySelectorAll('.tes');
const cari = document.getElementById('cari');
const tombol = document.getElementById('semua');

// Saring hasil pengujian sesuai kata kunci
cari.addEventListener('input', () => {
    const kata = cari.value.toLowerCase();
    daftar.forEach((tes) => {
        tes.classList.toggle('sembunyi', !tes.textContent.toLowerCase().includes(kata));
    });
});

// Buka atau tutup semua hasil
tombol.addEventListener('click', () => {
    const adaTerbuka = [...daftar].some((tes) => tes.open);
    daftar.forEach((tes) => { tes.open = !adaTerbuka; });
    tombol.textContent = adaTerbuka ? 'Buka semua' : 'Tutup semua';
});
