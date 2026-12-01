<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LA Minggu ke-6</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; }
        .header { display: flex; justify-content: space-between; align-items: center; }
        form { margin: 20px 0; display: flex; gap: 10px; }
        input { padding: 8px; flex: 1; }
        button { padding: 8px 15px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn-hapus { background: #dc3545; color: white; border: none; padding: 5px 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>LA Minggu ke-6 (Halo, <?= htmlspecialchars($_SESSION['username']); ?>)</h2>
        <a href="?logout=true">Logout</a>
    </div>

    <!-- Form Tambah Data -->
    <form id="formTambah">
        <input type="text" id="nama_item" placeholder="Nama Item / Data" required>
        <input type="text" id="keterangan" placeholder="Keterangan" required>
        <button type="submit">Tambah Data</button>
    </form>

    <!-- Tabel Data Realtime -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Item</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tabelBody">
            <!-- Data dimuat otomatis oleh JavaScript -->
        </tbody>
    </table>

    <script>
        // Fungsi mengambil & memperbarui tabel secara realtime
        function muatData() {
            fetch('api_data.php?aksi=tampil')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('tabelBody');
                    tbody.innerHTML = '';
                    data.forEach((row, index) => {
                        tbody.innerHTML += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${row.nama_item}</td>
                                <td>${row.keterangan}</td>
                                <td>
                                    <button class="btn-hapus" onclick="hapusData(${row.id})">Hapus</button>
                                </td>
                            </tr>
                        `;
                    });
                });
        }

        // Proses tambah data tanpa reload halaman
        document.getElementById('formTambah').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('nama_item', document.getElementById('nama_item').value);
            formData.append('keterangan', document.getElementById('keterangan').value);

            fetch('api_data.php?aksi=tambah', {
                method: 'POST',
                body: formData
            }).then(() => {
                document.getElementById('formTambah').reset();
                muatData(); // Langsung perbarui tabel
            });
        });

        // Proses hapus data tanpa reload halaman
        function hapusData(id) {
            if (confirm('Yakin ingin menghapus data ini?')) {
                fetch(`api_data.php?aksi=hapus&id=${id}`)
                    .then(() => {
                        muatData(); // Langsung perbarui tabel
                    });
            }
        }

        // Muat data pertama kali saat halaman dibuka
        muatData();
    </script>

</body>
</html>