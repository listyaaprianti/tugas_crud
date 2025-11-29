<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];

    // upload file
    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $filename = time() . "_" . $_FILES['image']['name'];
        $target = "uploads/" . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image_path = $target;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, category, price, stock, image_path, status)
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $price, $stock, $image_path, $status]);

    header("Location: index.php");
    exit;
}
?>

<h2>Tambah Produk</h2>
<form action="" method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="name" required><br><br>
    Kategori:
    <select name="category">
        <option>Elektronik</option>
        <option>Pakaian</option>
        <option>Makanan</option>
    </select><br><br>

    Harga: <input type="number" name="price" required><br><br>
    Stok: <input type="number" name="stock" required><br><br>

    Gambar: <input type="file" name="image"><br><br>

    Status:
    <select name="status">
        <option value="active">Aktif</option>
        <option value="inactive">Tidak Aktif</option>
    </select><br><br>

    <button type="submit">Simpan</button>
</form>
