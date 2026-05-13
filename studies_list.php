<?php
$obj = new Studies();
$rs = $obj->index();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Riwayat Pendidikan (Studies)</h2>
    <?php if (isset($_SESSION['MEMBER'])) : ?>
        <a href="index.php?hal=studies_form" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Studies
        </a>
    <?php endif; ?>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Instansi/Sekolah</th>
                        <th>Level</th>
                        <th>Keterangan</th>
                        <th>Tahun Lulus</th>
                        <th>Foto</th>
                        <?php if (isset($_SESSION['MEMBER'])) echo "<th class='text-center'>Aksi</th>"; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($rs as $row) :
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-bold"><?= $row['nama'] ?></td>
                            <td><span class="badge bg-info text-dark"><?= $row['level'] ?></span></td>
                            <td><?= $row['keterangan'] ?></td>
                            <td><?= $row['tahun_lulus'] ?></td>
                            <td>
                                <?php if(!empty($row['foto_sekolah'])): ?>
                                    <img src="uploads/<?= $row['foto_sekolah'] ?>" class="img-thumbnail" style="width: 80px; height: 60px; object-fit: cover;">
                                <?php else: ?>
                                    <small class="text-muted">No Image</small>
                                <?php endif; ?>
                            </td>
                            <?php if (isset($_SESSION['MEMBER'])) : ?>
                                <td class="text-center">
                                    <a href="index.php?hal=studies_form&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="studies_controller.php?id=<?= $row['id'] ?>&proses=hapus" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Hapus riwayat pendidikan di <?= $row['nama'] ?>?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>