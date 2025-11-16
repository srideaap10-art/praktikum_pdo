<?php
require_once 'Database.php';
$pdo = Database::getInstance();

try {
    $jurusan = 'Teknik Informatika';

    $sql = "SELECT * FROM mahasiswa WHERE jurusan = :jurusan";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':jurusan', $jurusan);
    $stmt->execute();

    $mahasiswas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>
<h1>Daftar Mahasiswa Jurusan Teknik Informatika</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
    </tr>

    <?php if (empty($mahasiswas)): ?>
        <tr><td colspan="3">Tidak ada data mahasiswa.</td></tr>
    <?php else: ?>
        <?php foreach ($mahasiswas as $mhs): ?>
        <tr>
            <td><?= htmlspecialchars($mhs['nim']) ?></td>
            <td><?= htmlspecialchars($mhs['nama']) ?></td>
            <td><?= htmlspecialchars($mhs['jurusan']) ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

</body>
</html>
