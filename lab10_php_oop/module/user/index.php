<h2>Daftar Pengguna</h2>
<?php
$users = [];
$galat = "";
try {
    $db    = new Database();
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $galat = "Data tidak dapat diambil dari database. Periksa config.php dan pastikan MySQL berjalan.";
}
?>
<?php if ($galat): ?><div class="alert alert-error"><?= Helper::e($galat) ?></div><?php endif; ?>

<a class="btn" href="<?= Helper::e(Helper::url("user/tambah")) ?>">+ Tambah Pengguna</a>

<table>
    <tr><th>No</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php if (!$users): ?><tr><td colspan="4">Belum ada data.</td></tr><?php endif; ?>
    <?php foreach ($users as $i => $u): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= Helper::e($u["nama"]) ?></td>
        <td><?= Helper::e($u["email"]) ?></td>
        <td>
            <a href="<?= Helper::e(Helper::url("user/ubah", ["id" => $u["id"]])) ?>">Ubah</a>
            <form method="post" action="<?= Helper::e(Helper::url("user/hapus")) ?>" class="inline"
                  onsubmit="return confirm('Hapus pengguna ini?');">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="id" value="<?= (int) $u["id"] ?>">
                <button type="submit" class="btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
