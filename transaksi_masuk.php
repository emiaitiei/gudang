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
$supplierList = $pdo->query("SELECT id_supplier, nama_supplier FROM supplier ORDER BY nama_supplier ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify($_POST['csrf'] ?? null);

    try {
        $idBarang = (int)($_POST['id_barang'] ?? 0);
        $idSupplier = ($_POST['id_supplier'] ?? '') === '' ? null : (int)($_POST['id_supplier'] ?? 0);
        $tanggalMasuk = trim((string)($_POST['tanggal_masuk'] ?? ''));
        $jumlah = (int)($_POST['jumlah'] ?? 0);
        $hargaBeli = trim((string)($_POST['harga_beli'] ?? ''));
        $hargaBeliVal = $hargaBeli === '' ? null : (int)$hargaBeli;

        if ($idBarang <= 0) {
            throw new RuntimeException('Pilih barang yang valid.');
        }
        if ($tanggalMasuk === '') {
            throw new RuntimeException('Tanggal masuk wajib diisi.');
        }
        if ($jumlah <= 0) {
            throw new RuntimeException('Jumlah wajib > 0.');
        }

        $pdo->beginTransaction();

        // Update stok sesuai jumlah masuk.
        $stmt = $pdo->prepare("UPDATE barang SET stok = COALESCE(CAST(stok AS SIGNED), 0) + ? WHERE id_barang = ?");
        $stmt->execute([$jumlah, $idBarang]);

        // Catat transaksi masuk.
        $stmt2 = $pdo->prepare("INSERT INTO barang_masuk (id_barang, id_supplier, tanggal_masuk, jumlah, harga_beli) VALUES (?, ?, ?, ?, ?)");
        $stmt2->execute([$idBarang, $idSupplier, $tanggalMasuk, $jumlah, $hargaBeliVal]);

        $pdo->commit();
        flash_set('success', 'Barang masuk berhasil dicatat. Stok diperbarui.');
        redirect('transaksi_masuk.php');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash_set('danger', 'Gagal mencatat barang masuk: ' . $e->getMessage());
        redirect('transaksi_masuk.php');
    }
}

$riwayatMasuk = $pdo->query("
    SELECT bm.id_masuk, bm.tanggal_masuk, bm.jumlah, bm.harga_beli,
           b.nama_barang, b.kode_barang,
           s.nama_supplier
    FROM barang_masuk bm
    INNER JOIN barang b ON b.id_barang = bm.id_barang
    LEFT JOIN supplier s ON s.id_supplier = bm.id_supplier
    ORDER BY bm.id_masuk DESC
    LIMIT 10
")->fetchAll();
?>
<?php page_header('Barang Masuk - Sistem Gudang'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Transaksi Barang Masuk</h4>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> mb-3" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="mb-3">Tambah Transaksi Barang Masuk</h5>
        <form method="post" action="transaksi_masuk.php">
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
                    <label class="form-label">Supplier (opsional)</label>
                    <select name="id_supplier" class="form-select">
                        <option value="">Tanpa Supplier</option>
                        <?php foreach ($supplierList as $s): ?>
                            <option value="<?= (int)$s['id_supplier'] ?>">
                                <?= htmlspecialchars($s['nama_supplier']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= htmlspecialchars(date('Y-m-d')) ?>" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" step="1" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Harga Beli (opsional)</label>
                    <input type="number" name="harga_beli" class="form-control" min="0" step="1">
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Simpan Transaksi Masuk</button>
                <a class="btn btn-outline-secondary" href="index.php">Kembali</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Riwayat Barang Masuk</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Harga Beli</th>
                        <th>Supplier</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$riwayatMasuk): ?>
                    <tr><td colspan="5" class="text-muted">Belum ada riwayat.</td></tr>
                <?php else: ?>
                    <?php foreach ($riwayatMasuk as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['tanggal_masuk'] ?? '') ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($r['nama_barang'] ?? '') ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($r['kode_barang'] ?? '') ?></div>
                            </td>
                            <td class="fw-semibold"><?= (int)($r['jumlah'] ?? 0) ?></td>
                            <td><?= $r['harga_beli'] === null ? '-' : htmlspecialchars((string)$r['harga_beli']) ?></td>
                            <td><?= htmlspecialchars($r['nama_supplier'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php page_footer(); ?>

