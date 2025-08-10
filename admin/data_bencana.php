<?php
require_once "../inc/auth_admin.php";
require_once "../inc/db.php";
include "../inc/header.php";

$tahun_list = [];
$bulan_list = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];
$res_tahun = $conn->query("SELECT DISTINCT YEAR(tanggal) as tahun FROM bencana ORDER BY tahun DESC");
while ($row = $res_tahun->fetch_assoc()) {
    $tahun_list[] = $row['tahun'];
}

$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$per_page = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

$sql = "FROM bencana WHERE 1=1";

if (!empty($tahun)) {
    $sql .= " AND YEAR(tanggal) = '$tahun'";
}

if (!empty($bulan)) {
    $sql .= " AND MONTH(tanggal) = '$bulan'";
}

if (!empty($cari)) {
    $esc_cari = $conn->real_escape_string($cari);
    $sql .= " AND (
        nama_bencana LIKE '%$esc_cari%' 
        OR jenis_bencana LIKE '%$esc_cari%' 
        OR lokasi LIKE '%$esc_cari%'
    )";
}

$total_res = $conn->query("SELECT COUNT(*) as total $sql");
$total_rows = $total_res->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $per_page);

$query = "SELECT * $sql ORDER BY created_at DESC LIMIT $offset, $per_page";
$result = $conn->query($query);
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-orange">📋 Data Bencana</h3>
        <a href="tambah_bencana.php" class="btn btn-outline-orange">➕ Tambah Bencana</a>
    </div>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-3">
            <select name="tahun" class="form-control">
                <option value="">-- Pilih Tahun --</option>
                <?php foreach ($tahun_list as $t): ?>
                    <option value="<?= $t ?>" <?= ($tahun == $t ? 'selected' : '') ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="bulan" class="form-control">
                <option value="">-- Pilih Bulan --</option>
                <?php foreach ($bulan_list as $num => $nama): ?>
                    <option value="<?= $num ?>" <?= ($bulan == $num ? 'selected' : '') ?>><?= $nama ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <input type="text" name="cari" class="form-control" placeholder="Cari bencana / lokasi / jenis..." value="<?= htmlspecialchars($cari) ?>">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr class="text-orange">
                    <th>ID</th>
                    <th>Nama Bencana</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Foto</th>
                    <th>Created By</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id_bencana'] ?></td>
                            <td><?= htmlspecialchars($row['nama_bencana']) ?></td>
                            <td><?= htmlspecialchars($row['jenis_bencana']) ?></td>
                            <td><?= htmlspecialchars($row['lokasi']) ?></td>
                            <td><?= date("d-m-Y", strtotime($row['tanggal'])) ?></td>
                            <td>
                                <?php if (!empty($row['foto'])): ?>
                                    <img src="../uploads/bencana/<?= $row['foto'] ?>" alt="Foto Bencana" width="80" class="rounded">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['created_by']) ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td><?= $row['updated_at'] ?></td>
                            <td>
                                <a href="edit_bencana.php?id=<?= $row['id_bencana'] ?>" class="btn btn-sm btn-outline-primary">✏ Edit</a>
                                <a href="hapus_bencana.php?id=<?= $row['id_bencana'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑 Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center text-muted">Tidak ada data bencana.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <nav>
        <ul class="pagination justify-content-center mt-3">
            <?php if ($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">« Prev</a></li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <li class="page-item"><a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">Next »</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

<?php include "../inc/footer.php"; ?>
