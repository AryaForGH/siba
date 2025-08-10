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

$sql = "SELECT * FROM bencana WHERE 1=1";
if (!empty($tahun)) {
    $sql .= " AND YEAR(tanggal) = '$tahun'";
}
if (!empty($bulan)) {
    $sql .= " AND MONTH(tanggal) = '$bulan'";
}
$sql .= " ORDER BY tanggal DESC";

$result = $conn->query($sql);
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-orange">🖨 Cetak Data Bencana</h3>
    </div>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-4">
            <select name="tahun" class="form-control">
                <option value="">-- Pilih Tahun --</option>
                <?php foreach ($tahun_list as $t): ?>
                    <option value="<?= $t ?>" <?= ($tahun == $t ? 'selected' : '') ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <select name="bulan" class="form-control">
                <option value="">-- Pilih Bulan --</option>
                <?php foreach ($bulan_list as $num => $nama): ?>
                    <option value="<?= $num ?>" <?= ($bulan == $num ? 'selected' : '') ?>><?= $nama ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 d-grid">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
        </div>
    </form>

    <?php if (!empty($tahun) || !empty($bulan)): ?>
        <div class="mb-3">
            <strong>Periode:</strong>
            <?= !empty($bulan) ? $bulan_list[$bulan] : 'Semua Bulan'; ?> <?= !empty($tahun) ? $tahun : '' ?>
        </div>
    <?php endif; ?>

    <!-- Tabel Data -->
    <div class="table-responsive shadow-sm rounded" id="print-area">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr class="text-orange">
                    <th>Nomor</th>
                    <th>Nama Bencana</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Foto</th>
                    <th>Deskripsi</th>
                    <!-- <th>Created By</th>
                    <th>Created At</th> -->
                </tr>
            </thead>
            <tbody>
    <?php if (!empty($result)): ?>
        <?php $no = 1; ?>
        <?php foreach ($result as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_bencana']) ?></td>
                <td><?= htmlspecialchars($row['jenis_bencana']) ?></td>
                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                <td><?= date("d-m-Y", strtotime($row['tanggal'])) ?></td>
                <td>
                    <?php if (!empty($row['foto'])): ?>
                        <img src="../uploads/bencana/<?= htmlspecialchars($row['foto']) ?>" alt="Foto Bencana" width="80" class="rounded">
                    <?php else: ?>
                        <span class="text-muted">Tidak ada</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                <!-- <td><?= htmlspecialchars($row['created_by']) ?></td>
                <td><?= $row['created_at'] ?></td> -->
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="8" class="text-center text-muted">Tidak ada data bencana.</td>
        </tr>
    <?php endif; ?>
</tbody>

            
        </table>
    </div>

    <div class="mt-3">
        <button onclick="window.print()" class="btn btn-success">🖨 Print</button>
    </div>
</div>

<?php include "../inc/footer.php"; ?>
