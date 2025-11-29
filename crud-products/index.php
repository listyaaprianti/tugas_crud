<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Data Produk</h2>
<a href="create.php">+ Tambah Produk</a>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Gambar</th><th>Status</th><th>Aksi</th>
    </tr>
    <?php foreach($products as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['name'] ?></td>
        <td><?= $p['category'] ?></td>
        <td><?= $p['price'] ?></td>
        <td><?= $p['stock'] ?></td>
        <td>
            <?php if($p['image_path']): ?>
                <img src="<?= $p['image_path'] ?>" width="60">
            <?php endif; ?>
        </td>
        <td><?= $p['status'] ?></td>
        <td>
            <a href="edit.php?id=<?= $p['id']?>">Edit</a> |
            <a href="delete.php?id=<?= $p['id']?>" onclick="return confirm('Hapus?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
