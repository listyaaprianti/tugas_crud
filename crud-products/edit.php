<?php
require 'db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Data tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];

    $image_path = $product['image_path'];

    if (!empty($_FILES['image']['name'])) {
        $filename = time() . "_" . $_FILES['image']['name'];
        $target = "uploads/" . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $image_path = $target;
        }
    }

    $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, price=?, stock=?, image_path=?, status=? WHERE id=?");
    $stmt->execute([$name, $category, $price, $stock, $image_path, $status, $id]);

    header("Location: index.php");
    exit;
}
?>

<h2>Edit Produk</h2>
<form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="name" value="<?= $product['name'] ?>" required><br><br>

    Kategori:
    <select name="category">
        <option <?= $product['category']=='Elektronik'?'selected':'' ?>>Elektronik</option>
        <option <?= $product['category']=='Pakaian'?'selected':'' ?>>Pakaian</option>
        <option <?= $product['category']=='Makanan'?'selected':'' ?>>Makanan</option>
    </select><br><br>

    Harga: <input type="number" name="price" value="<?= $product['price'] ?>" required><br><br>

    Stok: <input type="number" name="stock" value="<?= $product['stock'] ?>" required><br><br>

    Gambar saat ini:<br>
    <?php if($product['image_path']): ?>
        <img src="<?= $product['image_path'] ?>" width="80"><br><br>
    <?php endif; ?>

    Upload Gambar Baru (opsional): <input type="file" name="image"><br><br>

    Status:
    <select name="status">
        <option value="active" <?= $product['status']=='active'?'selected':'' ?>>Aktif</option>
        <option value="inactive" <?= $product['status']=='inactive'?'selected':'' ?>>Tidak Aktif</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>
