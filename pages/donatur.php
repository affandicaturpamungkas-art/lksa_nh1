<?php
session_start();
include '../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Authorization check: Semua yang terkait dengan donasi ZIS
if ($_SESSION['jabatan'] != 'Pimpinan' && $_SESSION['jabatan'] != 'Kepala LKSA' && $_SESSION['jabatan'] != 'Pegawai') {
    die("Akses ditolak.");
}

$id_lksa = $_SESSION['id_lksa'];

$sql = "SELECT * FROM Donatur";
if ($_SESSION['jabatan'] != 'Pimpinan') {
    $sql .= " WHERE ID_LKSA = '$id_lksa'";
}
$result = $conn->query($sql);
?>

<h1>Manajemen Donatur ZIS</h1>
<p>Kelola data donatur.</p>
<a href="#" class="btn btn-success">Tambah Donatur</a>

<table>
    <thead>
        <tr>
            <th>ID Donatur</th>
            <th>Nama Donatur</th>
            <th>No. WA</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['ID_donatur']; ?></td>
                <td><?php echo $row['Nama_Donatur']; ?></td>
                <td><?php echo $row['NO_WA']; ?></td>
                <td>
                    <a href="#" class="btn">Edit</a>
                    <a href="#" class="btn btn-danger">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php
include '../includes/footer.php';
$conn->close();
?>