<?php
include '../inc/db.php';
include '../inc/header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$result = mysqli_query($conn, "SELECT * FROM bencana WHERE id_bencana = '$id'");
if (mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan.</div>";
    include '../inc/footer.php';
    exit;
}
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_bencana = mysqli_real_escape_string($conn, $_POST['nama_bencana']);
    $jenis_bencana = mysqli_real_escape_string($conn, $_POST['jenis_bencana']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    if ($jenis_bencana === 'Lainnya' && !empty($_POST['jenis_bencana_lainnya'])) {
        $jenis_bencana = mysqli_real_escape_string($conn, $_POST['jenis_bencana_lainnya']);
    }

    $foto = $data['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $upload_dir = "../uploads/bencana/";
        $filename = time() . "_" . basename($_FILES['foto']['name']);
        $target_file = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            $foto = $filename;
        }
    }

    $update_sql = "UPDATE bencana SET 
        nama_bencana = '$nama_bencana',
        jenis_bencana = '$jenis_bencana',
        tanggal = '$tanggal',
        lokasi = '$lokasi',
        deskripsi = '$deskripsi',
        foto = '$foto'
        WHERE id_bencana = '$id'";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>alert('Data berhasil diperbarui'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal memperbarui data: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container mt-4">
    <h2>Edit Data Bencana</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama Bencana</label>
            <input type="text" name="nama_bencana" class="form-control" value="<?php echo htmlspecialchars($data['nama_bencana']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Bencana</label>
            <select name="jenis_bencana" id="jenis_bencana" class="form-control" required>
                <?php
                $jenis_list = ["Gempa", "Banjir", "Tsunami", "Kebakaran", "Gunung Meletus", "Tanah Longsor", "Lainnya"];
                foreach ($jenis_list as $jenis) {
                    $selected = ($data['jenis_bencana'] === $jenis) ? 'selected' : '';
                    echo "<option value='$jenis' $selected>$jenis</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3" id="jenis_lainnya_input" style="display: none;">
            <label class="form-label">Jenis Bencana Lainnya</label>
            <input type="text" name="jenis_bencana_lainnya" class="form-control" value="<?php echo (!in_array($data['jenis_bencana'], $jenis_list)) ? htmlspecialchars($data['jenis_bencana']) : ''; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?php echo htmlspecialchars($data['tanggal']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-control" value="<?php echo htmlspecialchars($data['lokasi']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto</label>
            <?php if (!empty($data['foto'])): ?>
                <div>
                    <img src="../uploads/bencana/<?php echo htmlspecialchars($data['foto']); ?>" width="150" class="mb-2">
                </div>
            <?php endif; ?>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="data_bencana.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisSelect = document.getElementById('jenis_bencana');
    const jenisInput = document.getElementById('jenis_lainnya_input');

    function toggleJenisLainnya() {
        if (jenisSelect.value === 'Lainnya') {
            jenisInput.style.display = 'block';
        } else {
            jenisInput.style.display = 'none';
        }
    }

    jenisSelect.addEventListener('change', toggleJenisLainnya);
    toggleJenisLainnya();
});
</script>

<?php include '../inc/footer.php'; ?>
