<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';
require_login();

$pdo = db();
$user = current_user();
$level = $user['level'] ?? 'Petugas';

// Flash message sederhana.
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
        if ($postAction === 'add') {
            if ($level !== 'Admin') {
                http_response_code(403);
                echo "Akses ditolak.";
                exit;
            }

            $kode = trim((string)($_POST['kode_barang'] ?? ''));
            $nama = trim((string)($_POST['nama_barang'] ?? ''));
            $kategori = trim((string)($_POST['kategori'] ?? ''));
            $stok = trim((string)($_POST['stok'] ?? ''));

            if ($kode === '' || $nama === '') {
                flash_set('danger', 'Kode dan nama barang wajib diisi.');
                redirect('barang.php?action=add');
            }

            $stokVal = $stok === '' ? null : (string)$stok;
            $stmt = $pdo->prepare("INSERT INTO barang (kode_barang, nama_barang, kategori, stok) VALUES (?, ?, ?, ?)");
            $stmt->execute([$kode, $nama, $kategori === '' ? null : $kategori, $stokVal]);
            flash_set('success', 'Barang berhasil ditambahkan.');
            redirect('barang.php');
        }

        if ($postAction === 'edit') {
            if ($level !== 'Admin') {
                http_response_code(403);
                echo "Akses ditolak.";
                exit;
            }

            $id = (int)($_POST['id_barang'] ?? 0);
            $kode = trim((string)($_POST['kode_barang'] ?? ''));
            $nama = trim((string)($_POST['nama_barang'] ?? ''));
            $kategori = trim((string)($_POST['kategori'] ?? ''));
            $stok = trim((string)($_POST['stok'] ?? ''));

            if ($id <= 0) {
                flash_set('danger', 'ID barang tidak valid.');
                redirect('barang.php');
            }
            if ($kode === '' || $nama === '') {
                flash_set('danger', 'Kode dan nama barang wajib diisi.');
                redirect('barang.php?action=edit&id=' . $id);
            }

            $stokVal = $stok === '' ? null : (string)$stok;
            $stmt = $pdo->prepare("UPDATE barang SET kode_barang = ?, nama_barang = ?, kategori = ?, stok = ? WHERE id_barang = ?");
            $stmt->execute([$kode, $nama, $kategori === '' ? null : $kategori, $stokVal, $id]);

            flash_set('success', 'Barang berhasil diperbarui.');
            redirect('barang.php');
        }

        if ($postAction === 'delete') {
            if ($level !== 'Admin') {
                http_response_code(403);
                echo "Akses ditolak.";
                exit;
            }

            $idDel = (int)($_POST['id_barang'] ?? 0);
            if ($idDel <= 0) {
                flash_set('danger', 'ID barang tidak valid.');
                redirect('barang.php');
            }

            $stmt = $pdo->prepare("DELETE FROM barang WHERE id_barang = ?");
            $stmt->execute([$idDel]);
            flash_set('success', 'Barang berhasil dihapus (jika tidak terpakai relasi).');
            redirect('barang.php');
        }

        flash_set('danger', 'Aksi tidak dikenal.');
        redirect('barang.php');
    } catch (Throwable $e) {
        flash_set('danger', 'Gagal memproses data: ' . $e->getMessage());
        if ($postAction === 'add') {
            redirect('barang.php?action=add');
        }
        if ($postAction === 'edit') {
            redirect('barang.php?action=edit&id=' . ($id ?? 0));
        }
        redirect('barang.php');
    }
}

$mode = '';
$formData = [
    'kode_barang' => '',
    'nama_barang' => '',
    'kategori' => '',
    'stok' => '',
];

if ($action === 'add') {
    $mode = 'add';
}

if ($action === 'edit') {
    $mode = 'edit';
    $row = $pdo->prepare("SELECT * FROM barang WHERE id_barang = ? LIMIT 1");
    $row->execute([$id]);
    $data = $row->fetch();
    if (!$data) {
        flash_set('danger', 'Barang tidak ditemukan.');
        redirect('barang.php');
    }
    $formData = [
        'kode_barang' => (string)($data['kode_barang'] ?? ''),
        'nama_barang' => (string)($data['nama_barang'] ?? ''),
        'kategori' => (string)($data['kategori'] ?? ''),
        'stok' => (string)($data['stok'] ?? ''),
    ];
}

$barangList = $pdo->query("SELECT * FROM barang ORDER BY id_barang DESC")->fetchAll();
?>
<?php page_header('Barang - Sistem Gudang'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Barang</h4>
    <?php if ($level === 'Admin'): ?>
        <a class="btn btn-primary" href="barang.php?action=add">+ Tambah Barang</a>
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
            <h5 class="mb-3"><?= $mode === 'add' ? 'Tambah Barang' : 'Edit Barang' ?></h5>
            <form method="post" action="barang.php">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                <input type="hidden" name="action" value="<?= htmlspecialchars($mode === 'add' ? 'add' : 'edit') ?>">
                <?php if ($mode === 'edit'): ?>
                    <input type="hidden" name="id_barang" value="<?= (int)$id ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" value="<?= htmlspecialchars($formData['kode_barang']) ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($formData['nama_barang']) ?>" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($formData['kategori']) ?>">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" value="<?= htmlspecialchars($formData['stok']) ?>" step="1">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><?= $mode === 'add' ? 'Simpan' : 'Update' ?></button>
                    <a class="btn btn-outline-secondary" href="barang.php">Batal</a>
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
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th class="text-end">Stok</th>
                            <?php if ($level === 'Admin'): ?>
                                <th class="text-end">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$barangList): ?>
                        <tr><td colspan="5" class="text-muted">Belum ada data.</td></tr>
                    <?php else: ?>
                        <?php foreach ($barangList as $b): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($b['kode_barang'] ?? '') ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($b['nama_barang'] ?? '') ?></div>
                                </td>
                                <td><?= htmlspecialchars($b['kategori'] ?? '-') ?></td>
                                <td class="text-end fw-semibold"><?= htmlspecialchars((string)($b['stok'] ?? '0')) ?></td>
                                <?php if ($level === 'Admin'): ?>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <a class="btn btn-sm btn-outline-primary" href="barang.php?action=edit&id=<?= (int)$b['id_barang'] ?>">Edit</a>
                                            <form method="post" action="barang.php" onsubmit="return confirm('Hapus barang ini?');">
                                                <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id_barang" value="<?= (int)$b['id_barang'] ?>">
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

