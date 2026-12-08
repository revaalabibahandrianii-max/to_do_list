
<?php
require_once "koneksi.php";
require_once __DIR__ . "/class/User.php";
require_once __DIR__ . "/class/PersonalUser.php";
require_once __DIR__ . "/class/Task.php";
require_once __DIR__ . "/class/Authorization.php";

Authorization::cekLogin();

$user = new PersonalUser($_SESSION['user_id'], $_SESSION['nama']);
$task = new Task($koneksi);
?>

<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2><?php echo $user->tampilkanNama(); ?></h2>

<p>
    Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!
    <a href="logout.php">Logout</a>
</p>

<h3>Tambah Tugas</h3>

<form action="tambah.php" method="POST">
    <label>Nama Tugas:</label>
    <input type="text" name="nama_tugas" placeholder="Masukkan nama tugas" required>
    <button type="submit">Tambah</button>
</form>

<h3>Daftar Tugas</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama Tugas</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = $task->tampil($user->getId());
    $no = 1;

    while ($row = mysqli_fetch_assoc($data)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>

        <td>
            <?php echo htmlspecialchars($row['nama_tugas']); ?>
        </td>

        <td>
            <form action="edit.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <input type="hidden" name="nama_tugas"
                    value="<?php echo htmlspecialchars($row['nama_tugas']); ?>">

                <select name="status" onchange="this.form.submit()">
                    <option value="Belum Selesai"
                        <?php if ($row['status'] == "Belum Selesai") echo "selected"; ?>>
                        Belum Selesai
                    </option>

                    <option value="Selesai"
                        <?php if ($row['status'] == "Selesai") echo "selected"; ?>>
                        Selesai
                    </option>
                </select>

                <input type="hidden" name="ubah" value="1">
            </form>
        </td>

        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |

            <a href="hapus.php?id=<?php echo $row['id']; ?>"
               onclick="return confirm('Yakin ingin menghapus tugas ini?')">
                Hapus
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

<p>
    Total tugas:
    <?php echo Task::total($koneksi, $user->getId()); ?>
</p>

<hr>

<h3>Riwayat Aktivitas Pengguna</h3>

<?php
$riwayat = $task->tampilkanRiwayatAktivitas();

if (count($riwayat) > 0) {
    foreach ($riwayat as $aktivitas) {
        echo "<p>" . htmlspecialchars($aktivitas) . "</p>";
    }
} else {
    echo "<p>Belum ada aktivitas.</p>";
}
?>

</body>
</html>
