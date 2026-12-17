<?php
$host = 'db';
$dbname = 'app_db';
$user = 'app_user';
$pass = trim(file_get_contents('/run/secrets/db_password'));

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");

if (!$conn) {
    die("Gagal terhubung ke database.");
}

$result = pg_query($conn, "SELECT id, nama, judul, isi FROM public.tes_backup ORDER BY id ASC");

if (!$result) {
    die("Query gagal: " . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Catatan Mahasiswa</title>
<style>
body {
    font-family: Arial;
    max-width: 800px;
    margin: 2rem auto;
    padding: 0 1rem;
}
h1 { color: #2563eb; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}
th { background: #f1f5f9; }
.status {
    background: #dcfce7;
    padding: 10px;
    border-radius: 6px;
}
</style>
</head>
<body>

<h1>📝 Data Catatan Mahasiswa</h1>
<p class="status">✅ Terhubung ke Database PostgreSQL</p>

<?php if (pg_num_rows($result) > 0): ?>
<table>
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Judul</th>
    <th>Isi</th>
</tr>

<?php while ($row = pg_fetch_assoc($result)): ?>
<tr>
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['nama']) ?></td>
    <td><?= htmlspecialchars($row['judul']) ?></td>
    <td><?= htmlspecialchars($row['isi']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<?php else: ?>
<p>Belum ada data dalam database.</p>
<?php endif; ?>

<br>
<a href="index.html">← Kembali ke Halaman Utama</a>

</body>
</html>
