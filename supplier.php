<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
require_login();

$pdo = db();
$user = current_user();
$level = $user['level'] ?? 'Petugas';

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
$action = (string)($_GET['action'] ?? '');
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify($_POST['csrf'] ?? null);
    $postAction = (string)($_POST['action'] ?? '');

    try {
        if ($postAction === 'add' || $postAction === 'edit' || $postAction === 'delete') {
            if ($level !== 'Admin') {
                http_response_code(403);
                echo "Akses ditolak.";
                exit;
            }
        }

        if ($postAction === 'add') {
            $nama = trim((string)($_POST['nama_supplier'] ?? ''));
            $alamat = trim((string)($_POST['alamat'] ?? ''));
            $noHp = trim((string)($_POST['no_hp'] ?? ''));

            if ($nama === '') {
                flash_set('danger', 'Nama supplier wajib diisi.');
                redirect('supplier.php?action=add');
            }

            $stmt = $pdo->prepare("INSERT INTO supplier (nama_supplier, alamat, no_hp) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $alamat === '' ? null : $alamat, $noHp === '' ? null : $noHp]);
            flash_set('success', 'Supplier berhasil ditambahkan.');
            redirect('supplier.php');
        }

        if ($postAction === 'edit') {
            $idSup = (int)($_POST['id_supplier'] ?? 0);
            $nama = trim((string)($_POST['nama_supplier'] ?? ''));
            $alamat = trim((string)($_POST['alamat'] ?? ''));
            $noHp = trim((string)($_POST['no_hp'] ?? ''));

            if ($idSup <= 0) {
                flash_set('danger', 'ID supplier tidak valid.');
                redirect('supplier.php');
            }
            if ($nama === '') {
                flash_set('danger', 'Nama supplier wajib diisi.');
                redirect('supplier.php?action=edit&id=' . $idSup);
            }

            $stmt = $pdo->prepare("UPDATE supplier SET nama_supplier = ?, alamat = ?, no_hp = ? WHERE id_supplier = ?");
            $stmt->execute([$nama, $alamat === '' ? null : $alamat, $noHp === '' ? null : $noHp, $idSup]);

            flash_set('success', 'Supplier berhasil diperbarui.');
            redirect('supplier.php');
        }

        if ($postAction === 'delete') {
            $idDel = (int)($_POST['id_supplier'] ?? 0);
            if ($idDel <= 0) {
                flash_set('danger', 'ID supplier tidak valid.');
                redirect('supplier.php');
            }

            $stmt = $pdo->prepare("DELETE FROM supplier WHERE id_supplier = ?");
            $stmt->execute([$idDel]);
            flash_set('success', 'Supplier berhasil dihapus (jika tidak terpakai relasi).');
            redirect('supplier.php');
        }

        flash_set('danger', 'Aksi tidak dikenal.');
        redirect('supplier.php');
    } catch (Throwable $e) {
        flash_set('danger', 'Gagal memproses data: ' . $e->getMessage());
        if ($postAction === 'add') {
            redirect('supplier.php?action=add');
        }
        if ($postAction === 'edit') {
            redirect('supplier.php?action=edit&id=' . ($id ?? 0));
        }
        redirect('supplier.php');
    }
}

$mode = '';
$formData = [
    'nama_supplier' => '',
    'alamat' => '',
    'no_hp' => '',
];

if ($action === 'add') {
    $mode = 'add';
}

if ($action === 'edit') {
    $mode = 'edit';
    $row = $pdo->prepare("SELECT * FROM supplier WHERE id_supplier = ? LIMIT 1");
    $row->execute([$id]);
    $data = $row->fetch();
    if (!$data) {
        flash_set('danger', 'Supplier tidak ditemukan.');
        redirect('supplier.php');
    }
    $formData = [
        'nama_supplier' => (string)($data['nama_supplier'] ?? ''),
        'alamat' => (string)($data['alamat'] ?? ''),
        'no_hp' => (string)($data['no_hp'] ?? ''),
    ];
}

$supplierList = $pdo->query("SELECT * FROM supplier ORDER BY id_supplier DESC")->fetchAll();
?>
<?php page_header('Supplier - Sistem Gudang'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Supplier</h4>
    <?php if ($level === 'Admin'): ?>
        <a class="btn btn-primary" href="supplier.php?action=add">+ Tambah Supplier</a>
    <?php endif; ?>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> mb-3" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if ($mode === 'add' || $mode === 'edit'): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3"><?= $mode === 'add' ? 'Tambah Supplier' : 'Edit Supplier' ?></h5>
            <form method="post" action="supplier.php">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= htmlspecialchars($mode === 'add' ? 'add' : 'edit') ?>">
                <?php if ($mode === 'edit'): ?>
                    <input type="hidden" name="id_supplier" value="<?= (int)$id ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama_supplier" class="form-control" value="<?= htmlspecialchars($formData['nama_supplier']) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($formData['alamat']) ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($formData['no_hp']) ?>">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><?= $mode === 'add' ? 'Simpan' : 'Update' ?></button>
                    <a class="btn btn-outline-secondary" href="supplier.php">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php if ($mode !== 'add' && $mode !== 'edit'): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <?php if ($level === 'Admin'): ?>
                                <th class="text-end">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$supplierList): ?>
                        <tr><td colspan="4" class="text-muted">Belum ada data.</td></tr>
                    <?php else: ?>
                        <?php foreach ($supplierList as $s): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($s['nama_supplier'] ?? '') ?></td>
                                <td><?= htmlspecialchars($s['alamat'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($s['no_hp'] ?? '-') ?></td>
                                <?php if ($level === 'Admin'): ?>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <a class="btn btn-sm btn-outline-primary" href="supplier.php?action=edit&id=<?= (int)$s['id_supplier'] ?>">Edit</a>
                                            <form method="post" action="supplier.php" onsubmit="return confirm('Hapus supplier ini?');">
                                                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id_supplier" value="<?= (int)$s['id_supplier'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php page_footer(); ?>

