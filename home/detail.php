<?php
include '../inc/db.php';
include '../inc/header.php';

// Cek parameter ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger text-center mt-4'>ID Bencana tidak ditemukan.</div>";
    include '../inc/footer.php';
    exit;
}

$id_bencana = intval($_GET['id']);

// Ambil data bencana dari database
$query = mysqli_query($conn, "SELECT * FROM bencana WHERE id_bencana = $id_bencana");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<div class='alert alert-danger text-center mt-4'>Data bencana tidak ditemukan.</div>";
    include '../inc/footer.php';
    exit;
}
?>

<div class="container my-4">
    <h2 class="mb-4 text-orange">Detail Bencana</h2>
    <div class="card shadow-sm">
        <?php if (!empty($data['foto'])): ?>
            <img src="../uploads/bencana/<?php echo htmlspecialchars($data['foto']); ?>" 
                 class="card-img-top" 
                 alt="<?php echo htmlspecialchars($data['nama_bencana']); ?>" 
                 style="height:300px; object-fit:cover;">
        <?php else: ?>
            <img src="../assets/images/no-image.png" 
                 class="card-img-top" 
                 alt="No Image" 
                 style="height:300px; object-fit:cover;">
        <?php endif; ?>
        
        <div class="card-body">
            <h4 class="card-title text-orange"><?php echo htmlspecialchars($data['nama_bencana']); ?></h4>
            <p class="card-text"><strong>Jenis Bencana:</strong> <?php echo htmlspecialchars($data['jenis_bencana']); ?></p>
            <p class="card-text"><strong>Tanggal Kejadian:</strong> <?php echo htmlspecialchars($data['tanggal']); ?></p>
            <p class="card-text"><strong>Lokasi:</strong> <?php echo htmlspecialchars($data['lokasi']); ?></p>
            <p class="card-text"><strong>Deskripsi:</strong><br><?php echo nl2br(htmlspecialchars($data['deskripsi'])); ?></p>
            <a href="index.php" class="btn btn-secondary mt-3">⬅ Kembali</a>
        </div>
    </div>
</div>

<?php include '../inc/footer.php'; ?>
