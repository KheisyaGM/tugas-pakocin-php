<?php
include __DIR__ . '/../config/config.php';
// Debugging: pastikan koneksi berhasil
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tugas</title>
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

<h2>Tambah Tugas 📌</h2>

<a href="public/index.php">Back</a>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Judul tugas" required><br><br>
    
    <textarea name="description" placeholder="Deskripsi"></textarea><br><br>
    
    <input type="date" name="deadline"><br><br>

    <input type="file" name="image"><br><br> <!-- TAMBAHAN -->
    
    <button type="submit" name="submit">Simpan</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $deadline = $_POST['deadline'];

    $imageName = null;

    // proses upload gambar
    if ($_FILES['image']['name']) {
        $filename = time() . '_' . $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        $uploadPath = __DIR__ . '/../uploads/' . $filename;

        move_uploaded_file($tmp, $uploadPath);

        $imageName = $filename;
    }

    $query = "INSERT INTO tasks (title, description, deadline, image) 
              VALUES ('$title', '$desc', '$deadline', '$imageName')";

    if (mysqli_query($conn, $query)) {
        header("Location: public/index.php"); // atau ../index.php sesuai punyamu
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

</body>
</html>