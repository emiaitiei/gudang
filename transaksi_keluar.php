<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
require_login();

$pdo = db();
$user = current_user();

function flash_get(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

$flash = flash_get();

$barangList = $pdo->query("SELECT id_barang, nama_barang, kode_barang FROM barang ORDER BY nama_barang ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify($_POST['csrf'] ?? null);

    try {
        $idBarang = (int)($_POST['id_barang'] ?? 0);
        $tanggalKeluar = trim((string)($_POST['tanggal_keluar'] ?? ''));
        $jumlah = (int)($_POST['jumlah'] ?? 0);
        $keterangan = trim((string)($_POST['keterangan'] ?? ''));

        if ($idBarang <= 0) {
            throw new RuntimeException('Pilih barang yang valid.');
        }
        if ($tanggalKeluar === '') {
           	throw new RuntimeException('Tanggal keluar wajib diisi.');
        }
        if ($jumlah <= 0) {
            throw new RuntimeException('Jumlah wajib > 0.');
        }

        $pdo->beginTransaction();

        // Ambil stok saat ini dan kunci baris.
        $stmt = $pdo->prepare("SELECT stok FROM barang WHERE id_barang = ? FOR UPDATE");
        $stmt->execute([$idBarang]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('Barang tidak ditemukan.');
        }

        $stokSaatIni = (int)($row['stok'] === null ? 0 : (string)$row['stok']);
        if ($stokSaatIni < $jumlah) {
            throw new RuntimeException("Stok tidak cukup. Stok saat ini: {$stokSaatIni}, diminta: {$jumlah}.");
        }

        // Update stok.
        $stmt2 = $pdo->prepare("UPDATE barang SET stok = COALESCE(CAST(stok AS SIGNED), 0) - ? WHERE id_barang = ?");
        $stmt2->execute([$jumlah, $idBarang]);

        // Catat transaksi keluar.
        $stmt3 = $pdo->prepare("INSERT INTO barang_keluar (id_barang, tanggal_keluar, jumlah, keterangan) VALUES (?, ?, ?, ?)");
        $stmt3->execute([$idBarang, $tanggalKeluar, $jumlah, $keterangan === '' ? null : $keterangan]);

        $pdo->commit();
        flash_set('success', 'Barang keluar berhasil dicatat. Stok diperbarui.');
        redirect('transaksi_keluar.php');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash_set('danger', 'Gagal mencatat barang keluar: ' . $e->getMessage());
        redirect('transaksi_keluar.php');
    }
}

$riwayatKeluar = $pdo->query("
    SELECT bk.id_keluar, bk.tanggal_keluar, bk.jumlah, bk.keterangan,
           b.nama_barang, b.kode_barang
    FROM barang_keluar bk
    INNER JOIN barang b ON b.id_barang = bk.id_barang
    ORDER BY bk.id_keluar DESC
    LIMIT 10
")->fetchAll();
?>
<?php page_header('Barang Keluar - Sistem Gudang'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Transaksi Barang Keluar</h4>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> mb-3" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="mb-3">Tambah Transaksi Barang Keluar</h5>
        <form method="post" action="transaksi_keluar.php">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Barang</label>
                    <select name="id_barang" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php foreach ($barangList as $b): ?>
                            <option value="<?= (int)$b['id_barang'] ?>">
                                <?= htmlspecialchars($b['kode_barang'] . ' - ' . $b['nama_barang']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" class="form-control" value="<?= htmlspecialchars(date('Y-m-d')) ?>" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" step="1" required>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Keterangan (opsional)</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="mis. Penjualan/Permintaan">
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Simpan Transaksi Keluar</button>
                <a class="btn btn-outline-secondary" href="index.php">Kembali</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Riwayat Barang Keluar</h5>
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
                <?php if (!$riwayatKeluar): ?>
                    <tr><td colspan="4" class="text-muted">Belum ada riwayat.</td></tr>
                <?php else: ?>
                    <?php foreach ($riwayatKeluar as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['tanggal_keluar'] ?? '') ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($r['nama_barang'] ?? '') ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($r['kode_barang'] ?? '') ?></div>
                            </td>
                            <td class="fw-semibold"><?= (int)($r['jumlah'] ?? 0) ?></td>
                            <td><?= htmlspecialchars($r['keterangan'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php page_footer(); ?>

