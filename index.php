<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
require_login();

$pdo = db();

$countBarang = (int)($pdo->query("SELECT COUNT(*) AS c FROM barang")->fetch()['c'] ?? 0);
$totalStokRow = $pdo->query("SELECT COALESCE(SUM(CAST(stok AS SIGNED)), 0) AS s FROM barang")->fetch();
$totalStok = (int)($totalStokRow['s'] ?? 0);

$recentMasuk = $pdo->query("
    SELECT bm.id_masuk, bm.tanggal_masuk, bm.jumlah, bm.harga_beli,
           b.nama_barang, b.kode_barang, s.nama_supplier
    FROM barang_masuk bm
    INNER JOIN barang b ON b.id_barang = bm.id_barang
    LEFT JOIN supplier s ON s.id_supplier = bm.id_supplier
    ORDER BY bm.id_masuk DESC
    LIMIT 5
")->fetchAll();

$recentKeluar = $pdo->query("
    SELECT bk.id_keluar, bk.tanggal_keluar, bk.jumlah, bk.keterangan,
           b.nama_barang, b.kode_barang
    FROM barang_keluar bk
    INNER JOIN barang b ON b.id_barang = bk.id_barang
    ORDER BY bk.id_keluar DESC
    LIMIT 5
")->fetchAll();
?>
<?php page_header('Dashboard - Sistem Gudang'); ?>

<div class="row g-3">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Jenis Barang</div>
                <div class="display-6 fw-bold text-primary"><?= $countBarang ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Stok</div>
                <div class="display-6 fw-bold text-primary"><?= $totalStok ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Akun</div>
                <div class="fw-semibold"><?= htmlspecialchars(current_user()['username'] ?? '') ?></div>
                <div class="text-muted small"><?= htmlspecialchars(current_user()['level'] ?? '') ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Barang Masuk Terbaru</h5>
                    <a class="btn btn-outline-primary btn-sm" href="transaksi_masuk.php">Tambah</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Supplier</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!$recentMasuk): ?>
                            <tr><td colspan="4" class="text-muted">Belum ada data.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentMasuk as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['tanggal_masuk'] ?? '') ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($row['nama_barang'] ?? '') ?></div>
                                        <div class="text-muted small"><?= htmlspecialchars($row['kode_barang'] ?? '') ?></div>
                                    </td>
                                    <td class="fw-semibold"><?= (int)$row['jumlah'] ?></td>
                                    <td><?= htmlspecialchars($row['nama_supplier'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Barang Keluar Terbaru</h5>
                    <a class="btn btn-outline-primary btn-sm" href="transaksi_keluar.php">Tambah</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!$recentKeluar): ?>
                            <tr><td colspan="4" class="text-muted">Belum ada data.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentKeluar as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['tanggal_keluar'] ?? '') ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($row['nama_barang'] ?? '') ?></div>
                                        <div class="text-muted small"><?= htmlspecialchars($row['kode_barang'] ?? '') ?></div>
                                    </td>
                                    <td class="fw-semibold"><?= (int)$row['jumlah'] ?></td>
                                    <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php page_footer(); ?>

