<?php
require_once 'Database.php';
$pdo = Database::getInstance();

// Ambil semua jurusan untuk dropdown
$jurusanStmt = $pdo->query("SELECT id, nama_jurusan FROM jurusan ORDER BY nama_jurusan ASC");
$jurusanList = $jurusanStmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil filter jurusan
$filterJurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : "";

// Ambil sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : "";

// Whitelist untuk keamanan sorting
$allowedSorts = [
    'nama_asc' => 'm.nama ASC',
    'nama_desc' => 'm.nama DESC',
    'nim_asc' => 'm.nim ASC',
    'nim_desc' => 'm.nim DESC'
];

$orderBy = "m.id ASC"; // default
if (isset($allowedSorts[$sort])) {
    $orderBy = $allowedSorts[$sort];
}

// Query dasar JOIN
$sql = "
    SELECT m.nim, m.nama, j.nama_jurusan
    FROM mahasiswa m
    LEFT JOIN jurusan j ON m.jurusan = j.id
";

$params = [];

// Filter jurusan jika dipilih
if (!empty($filterJurusan)) {
    $sql .= " WHERE m.jurusan = :jurusan";
    $params[':jurusan'] = $filterJurusan;
}

// Tambahkan sorting
$sql .= " ORDER BY $orderBy";

// Eksekusi query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$mahasiswas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa & Jurusan</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f5f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        form {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        select, button {
            padding: 8px 12px;
            border: 1px solid #bbb;
            border-radius: 6px;
            font-size: 14px;
            background: #fff;
        }

        button {
            background: #4A6CF7;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 500;
        }

        button:hover {
            background: #3B57C4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #4A6CF7;
            color: white;
            padding: 10px;
            font-weight: 500;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
        }

        tr:hover td {
            background: #f5f7ff;
        }

        .empty {
            text-align: center;
            padding: 15px;
            font-style: italic;
            color: gray;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Data Mahasiswa (JOIN Jurusan)</h2>

<form method="GET">
    <select name="jurusan">
        <option value="">-- Semua Jurusan --</option>
        <?php foreach ($jurusanList as $j): ?>
            <option value="<?= $j['id']; ?>" <?= ($filterJurusan == $j['id']) ? 'selected' : ''; ?>>
                <?= $j['nama_jurusan']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="sort">
        <option value="">Urutkan</option>
        <option value="nama_asc" <?= $sort == 'nama_asc' ? 'selected' : ''; ?>>Nama A → Z</option>
        <option value="nama_desc" <?= $sort == 'nama_desc' ? 'selected' : ''; ?>>Nama Z → A</option>
        <option value="nim_asc" <?= $sort == 'nim_asc' ? 'selected' : ''; ?>>NIM Terkecil</option>
        <option value="nim_desc" <?= $sort == 'nim_desc' ? 'selected' : ''; ?>>NIM Terbesar</option>
    </select>

    <button type="submit">Terapkan</button>
</form>

<table>
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
    </tr>

    <?php if (empty($mahasiswas)): ?>
        <tr><td colspan="3" class="empty">Tidak ada data mahasiswa yang ditemukan.</td></tr>
    <?php else: ?>
        <?php foreach ($mahasiswas as $m): ?>
        <tr>
            <td><?= $m['nim']; ?></td>
            <td><?= $m['nama']; ?></td>
            <td><?= $m['nama_jurusan']; ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

</div>

</body>
</html>
