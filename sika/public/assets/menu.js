// Menu samping untuk halaman di folder mahasiswa/
(() => {
    const gaya = document.createElement('style');
    gaya.textContent = `
        body.ada-menu { padding-left: 230px !important; }
        #menu-sika { position: fixed; top: 0; left: 0; bottom: 0; width: 230px; box-sizing: border-box;
            background: #24395c; padding: 20px 12px; font-family: "Segoe UI", sans-serif; }
        #menu-sika h2 { color: #fff; margin: 0 12px 20px; }
        #menu-sika a { display: block; color: #cdd8ee; text-decoration: none; padding: 11px 12px;
            border-radius: 8px; margin-bottom: 4px; }
        #menu-sika a:hover, #menu-sika a.aktif { background: #325ea2; color: #fff; }
    `;
    document.head.appendChild(gaya);

    const menu = document.createElement('nav');
    menu.id = 'menu-sika';
    menu.innerHTML = `
        <h2>SIKA</h2>
        <a href="../index.php">Dashboard</a>
        <a href="../mahasiswa/index.php">Data Mahasiswa</a>
        <a href="../mahasiswa/tambah.php">Tambah Mahasiswa</a>
        <a href="../public/oop-test.php">Pengujian OOP</a>
    `;

    // Tandai menu yang sedang dibuka
    const sekarang = location.pathname.replace(/\/$/, "/index.php");
    menu.querySelectorAll('a').forEach((a) => {
        if (a.pathname === sekarang) a.classList.add('aktif');
    });

    document.body.classList.add('ada-menu');
    document.body.prepend(menu);
})();
