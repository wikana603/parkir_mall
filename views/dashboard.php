<h2>Daftar Parkir Mall</h2>
<table border="1">
    <tr>
        <th>Plat</th>
        <th>Area</th>
        <th>Masuk</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $data->fetch(PDO::FETCH_ASSOC)): ?>
    <tr>
        <td><?= $row['plat_nomor'] ?></td>
        <td><?= $row['nama_area'] ?></td>
        <td><?= $row['waktu_masuk'] ?></td>
        <td><a href="index.php?action=checkout&id=<?= $row['id_parkir'] ?>">Checkout</a></td>
    </tr>
    <?php endwhile; ?>
</table>