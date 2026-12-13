
<?php
// users/dataUser.php

session_start();
require_once '../config/koneksi.php';

// Mengambil kata kunci pencarian
$keyword = trim($_GET['keyword'] ?? '');

// Jika ada kata kunci, lakukan pencarian
if ($keyword !== '') {

    $cari = "%{$keyword}%";

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM users
         WHERE name LIKE ? OR email LIKE ?
         ORDER BY id DESC"
    );

    mysqli_stmt_bind_param($stmt, "ss", $cari, $cari);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

} else {

    // Jika tidak mencari, tampilkan semua user
    $query = "SELECT * FROM users ORDER BY id DESC";
    $result = mysqli_query($conn, $query);
}

// Menampung data user
$users = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Users - PWeb Akademik</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav class="navbar">

    <a href="../index.php" class="brand">
        PWeb Akademik
    </a>

    <div>
        <a href="../auth/register.php">+ Tambah User</a>
        <a href="../auth/logout.php">Logout</a>
    </div>

</nav>

<div class="container">

    <div class="table-wrapper">

        <h2 style="margin-bottom:20px;color:#1F4E79">
            Daftar Pengguna Terdaftar
        </h2>

        <!-- FORM PENCARIAN -->
        <form method="GET" action="dataUser.php"
              style="margin-bottom:20px;">

            <input
                type="text"
                name="keyword"
                placeholder="Cari nama atau email..."
                value="<?= htmlspecialchars($keyword) ?>"
            >

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            <a href="dataUser.php" class="btn btn-primary">
                Reset
            </a>

        </form>

        <!-- HASIL PENCARIAN -->
        <?php if (empty($users)): ?>

            <p style="text-align:center;color:#888">
                <?php if ($keyword !== ''): ?>
                    Data pengguna tidak ditemukan.
                <?php else: ?>
                    Belum ada data pengguna.
                <?php endif; ?>
            </p>

        <?php else: ?>

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no = 1; ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($user['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($user['address']) ?>
                            </td>

                            <td>

                                <a
                                    href="detail.php?id=<?= $user['id'] ?>"
                                    class="btn btn-primary"
                                    style="font-size:12px;padding:5px 10px"
                                >
                                    Detail
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    </div>

</div>

<script src="../assets/js/script.js"></script>

</body>
</html>
