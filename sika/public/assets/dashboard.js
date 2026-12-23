// Tampilkan atau sembunyikan menu samping
document.getElementById('tombol-menu').addEventListener('click', () => {
    document.getElementById('menu').classList.toggle('tutup');
});

// Jam berjalan
const jam = document.getElementById('jam');
const perbarui = () => { jam.textContent = new Date().toLocaleString('id-ID'); };
perbarui();
setInterval(perbarui, 1000);
