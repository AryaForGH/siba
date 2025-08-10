<?php
include '../inc/db.php';
include '../inc/header.php';

// Ambil tahun untuk dropdown
$tahun_result = mysqli_query($conn, "SELECT DISTINCT YEAR(tanggal) as tahun FROM bencana ORDER BY tahun DESC");

// Ambil filter dari GET
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : '';
$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12; // jumlah per halaman
$offset = ($page - 1) * $limit;

// Base query
$sql = "FROM bencana WHERE 1";

// Filter tahun
if (!empty($tahun_filter)) {
    $sql .= " AND YEAR(tanggal) = '" . mysqli_real_escape_string($conn, $tahun_filter) . "'";
}
// Filter bulan
if (!empty($bulan_filter)) {
    $sql .= " AND MONTH(tanggal) = '" . mysqli_real_escape_string($conn, $bulan_filter) . "'";
}
// Filter pencarian
if (!empty($cari)) {
    $search = mysqli_real_escape_string($conn, $cari);
    $sql .= " AND (nama_bencana LIKE '%$search%' 
                OR jenis_bencana LIKE '%$search%'
                OR lokasi LIKE '%$search%')";
}

// Hitung total data
$total_result = mysqli_query($conn, "SELECT COUNT(*) as total " . $sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data dengan limit & offset
$query = mysqli_query($conn, "SELECT * " . $sql . " ORDER BY tanggal DESC LIMIT $limit OFFSET $offset");
?>

<h2 class="mb-4">Daftar Bencana</h2>

<form method="GET" class="row g-2 mb-4 align-items-center">
    <div class="col-auto">
        <select name="tahun" class="form-select form-select-sm">
            <option value="">Tahun</option>
            <?php while ($t = mysqli_fetch_assoc($tahun_result)): ?>
                <option value="<?php echo $t['tahun']; ?>" <?php if ($tahun_filter == $t['tahun']) echo 'selected'; ?>>
                    <?php echo $t['tahun']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="col-auto">
        <select name="bulan" class="form-select form-select-sm">
            <option value="">Bulan</option>
            <?php 
            $bulan_arr = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
            ];
            foreach ($bulan_arr as $num => $nama): ?>
                <option value="<?php echo $num; ?>" <?php if ($bulan_filter == $num) echo 'selected'; ?>>
                    <?php echo $nama; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto">
        <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari..." value="<?php echo htmlspecialchars($cari); ?>">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        <a href="index.php" class="btn btn-secondary btn-sm">Reset</a>
    </div>
</form>

<div class="row">
<?php if (mysqli_num_rows($query) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($query)): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <?php if (!empty($row['foto'])): ?>
                    <img src="../uploads/bencana/<?php echo htmlspecialchars($row['foto']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($row['nama_bencana']); ?>" 
                         style="height:200px; object-fit:cover;">
                <?php else: ?>
                    <img src="../assets/images/no-image.png" 
                         class="card-img-top" 
                         alt="No Image" 
                         style="height:200px; object-fit:cover;">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['nama_bencana']); ?></h5>
                    <p class="card-text text-muted mb-1"><strong>Jenis:</strong> <?php echo htmlspecialchars($row['jenis_bencana']); ?></p>
                    <p class="card-text text-muted mb-1"><strong>Tanggal:</strong> <?php echo htmlspecialchars($row['tanggal']); ?></p>
                    <p class="card-text text-muted mb-3"><strong>Lokasi:</strong> <?php echo htmlspecialchars($row['lokasi']); ?></p>
                    <a href="../home/detail.php?id=<?php echo $row['id_bencana']; ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="col-12">
        <div class="alert alert-info text-center">
            Data tidak ditemukan.
        </div>
    </div>
<?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
<nav>
    <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
            <li class="page-item"><a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">« Prev</a></li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>
        
        <?php if ($page < $total_pages): ?>
            <li class="page-item"><a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">Next »</a></li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>

<?php include '../inc/footer.php'; ?>
