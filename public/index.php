<?php
include __DIR__ . '/../config/config.php';

$data = mysqli_query($conn, "SELECT * FROM tasks");

$datas = [];
while ($row = mysqli_fetch_assoc($data)) {
    $datas[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>List Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">

<div class="container mt-5">

    <h2 class="mb-4 fw-bold">📌 List Tugas</h2>

    <a href="add.php" class="btn btn-primary mb-3">
        + Tambah Tugas
    </a>

    <table class="table table-bordered table-hover shadow-sm bg-white">
        <thead class="table-dark">
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Deadline</th>
                <th>Gambar</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($datas as $data) : ?>
            <tr>
                <td><?= $data['title'] ?></td>
                <td><?= $data['description'] ?></td>
                <td><?= $data['deadline'] ?></td>
                <td>
                    <?php if ($data['image']) : ?>
                        <img src="../uploads/<?= $data['image'] ?>" alt="Gambar Tugas" width="100">
                    <?php endif; ?>
                </td>
                <td>
                    <a href="../edit.php?id=<?= $data['id'] ?>" class="btn btn-success btn-sm">
                        Edit
                    </a>

                    <a href="../delete.php?id=<?= $data['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin hapus?')">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>

</div>

</body>
</html>