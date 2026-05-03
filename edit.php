<?php
include __DIR__ . '/config/config.php';

$id = $_GET['id'];

// ambil data berdasarkan id
$result = mysqli_query($conn, "SELECT * FROM tasks WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas</title>
</head>

<style>
    a {
        display: block;
        margin-bottom: 10px;
        padding: 5px 10px;
        background-color: skyblue;
        color: white;
        width: 20%;
        border-radius: 3px;
        text-decoration: none;
    }
</style>
<body>

<h2>Edit Tugas ✏️</h2>

<a href="public/index.php">Back</a>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" value="<?= $data['title'] ?>" required><br><br>
    
    <textarea name="description"><?= $data['description'] ?></textarea><br><br>
    
    <input type="date" name="deadline" value="<?= $data['deadline'] ?>"><br><br>
    
    <p>Gambar Sekarang:</p>
<?php if ($data['image']) : ?>
    <img src="uploads/<?= $data['image'] ?>" width="100"><br><br>
<?php else : ?>
    <span>Tidak ada gambar</span><br><br>
<?php endif; ?>

<input type="file" name="image"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $deadline = $_POST['deadline'];

    $imageName = $data['image']; // Pertahankan gambar lama jika tidak diunggah baru

    // proses upload gambar baru
    if ($_FILES['image']['name']) {
        $filename = time() . '_' . $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        $uploadPath = __DIR__ . '/uploads/' . $filename;

        move_uploaded_file($tmp, $uploadPath);

        $imageName = $filename;
    }

    mysqli_query($conn, "UPDATE tasks SET 
        title='$title',
        description='$desc',
        deadline='$deadline',
        image='$imageName'

        WHERE id=$id
    ");

    header("Location: /tugas/public/index.php");
    exit;
}
?>

</body>
</html>