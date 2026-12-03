<nav class="sidebar">
    <a href="<?= Helper::e(Helper::url("user/index")) ?>"  class="<?= ($routeKey ?? "") === "user/index" ? "active" : "" ?>">Daftar Pengguna</a>
    <a href="<?= Helper::e(Helper::url("user/tambah")) ?>" class="<?= ($routeKey ?? "") === "user/tambah" ? "active" : "" ?>">Tambah Pengguna</a>
</nav>
