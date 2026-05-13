<?php
// Objek Level dibuat di sini
$obj = new Level();
$rs = $obj->index();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Data Level</h2>
    <?php if (isset($_SESSION['MEMBER'])) : ?>
        <a href="index.php?hal=level_form" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah Level
        </a>
    <?php endif; ?>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Level</th>
                        <?php if (isset($_SESSION['MEMBER'])) : ?>
                            <th width="25%" class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($rs as $row) :
                    ?>
                        <tr>
                            <td><?= $no ?></td>
                            <td><?= $row['nama'] ?></td>
                            <?php if (isset($_SESSION['MEMBER'])) : ?>
                                <td class="text-center">
                                    <a href="index.php?hal=level_form&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </a>
                                    <a href="level_controller.php?id=<?= $row['id'] ?>&proses=hapus" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus data <?= $row['nama'] ?>?')">
                                        <i class="bi bi-trash-fill"></i> Hapus
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php
                        $no++;
                    endforeach;
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>