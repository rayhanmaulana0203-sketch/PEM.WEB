<?php
// Ambil data dari tabel level untuk dropdown jenjang (SD, SMP, SMA, dll)
$obj_level = new Level();
$rs_level = $obj_level->index();
?>

<div class="card p-4 shadow-sm">
    <h3>Tambah Riwayat Sekolah</h3>
    <form method="POST" action="studies_controller.php">
        <div class="mb-3">
            <label class="form-label">Nama Sekolah/Kampus</label>
            <input type="text" name="nama" class="form-control" placeholder="Contoh: SMKN 1 Jakarta" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenjang Pendidikan</label>
            <select name="idlevel" class="form-control" required>
                <option value="">-- Pilih Jenjang --</option>
                <?php foreach($rs_level as $l): ?>
                    <option value="<?= $l['id'] ?>"><?= $l['nama'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" placeholder="Contoh: Jurusan Teknik Informatika"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Lulus</label>
            <input type="number" name="tahun_lulus" class="form-control" placeholder="Contoh: 2025">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Sekolah (Nama File)</label>
            <input type="text" name="foto_sekolah" class="form-control" placeholder="Contoh: sekolah.jpg">
        </div>

        <button type="submit" name="proses" value="simpan" class="btn btn-primary">Simpan Data</button>
    </form>
</div>