<?php
// ❌ JANGAN ADA session_start() & redirect di sini

$ar_judul = ['NO', 'KODE', 'NAMA SEKOLAH', 'JENJANG', 'STATUS', 'BIAYA', 'TAHUN', 'FOTO'];

$obj_produk = new Produk();
$rs = $obj_produk->index();
?>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">📚 Data Riwayat Studi</h4>
            <a href="index.php?hal=produk_form" class="btn btn-primary">
                + Tambah Riwayat
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <?php foreach ($ar_judul as $jdl): ?>
                            <th><?= $jdl ?></th>
                        <?php endforeach; ?>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($rs)): ?>
                        <?php $no = 1;
                        foreach ($rs as $produk): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($produk['kode']) ?></td>
                                <td><?= htmlspecialchars($produk['nama']) ?></td>
                                <td><?= htmlspecialchars($produk['kategori']) ?></td>
                                <td><?= htmlspecialchars($produk['kondisi']) ?></td>
                                <td>Rp <?= number_format($produk['harga'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($produk['stok']) ?></td>

                                <td>
                                    <img src="img/<?= !empty($produk['foto']) ? $produk['foto'] : 'nophoto.jpg' ?>"
                                        width="60" class="img-thumbnail">
                                </td>

                                <td>
                                    <a href="index.php?hal=produk_detail&id=<?= $produk['id'] ?>"
                                        class="btn btn-info btn-sm">
                                        Detail
                                    </a>

                                    <a href="index.php?hal=produk_form&id=<?= $produk['id'] ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form method="POST" action="controller/produkController.php"
                                        style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $produk['id'] ?>">

                                        <button type="submit"
                                            name="proses" value="hapus"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus data ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                Data belum tersedia
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>