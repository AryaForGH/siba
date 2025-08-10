<?php
require_once "../inc/db.php";
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_bencana = trim(mysqli_real_escape_string($conn, $_POST['nama_bencana']));
    $jenis_bencana = trim(mysqli_real_escape_string($conn, $_POST['jenis_bencana']));
    $lokasi = trim(mysqli_real_escape_string($conn, $_POST['lokasi']));
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $deskripsi = trim(mysqli_real_escape_string($conn, $_POST['deskripsi']));
    $created_by = $_SESSION['admin_id'];

    $foto = "default.jpg";
    if (!empty($_FILES['foto']['name'])) {
        $target_dir = "../uploads/bencana/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES['foto']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            $foto = $file_name;
        }
    }

    if (empty($nama_bencana) || empty($jenis_bencana) || empty($lokasi) || empty($tanggal) || empty($deskripsi)) {
        $message = "<div class='alert alert-danger'>Semua field wajib diisi!</div>";
    } else {
        $sql = "INSERT INTO bencana 
                (nama_bencana, jenis_bencana, lokasi, tanggal, deskripsi, foto, created_by) 
                VALUES ('$nama_bencana', '$jenis_bencana', '$lokasi', '$tanggal', '$deskripsi', '$foto', '$created_by')";

        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>Data bencana berhasil ditambahkan!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Gagal menyimpan data: " . mysqli_error($conn) . "</div>";
        }
    }
}

include "../inc/header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0">
                <h4 class="mb-0 text-orange">Tambah Data Bencana</h4>
            </div>
            <div class="card-body">
                <?= $message; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Bencana</label>
                        <input type="text" name="nama_bencana" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Bencana</label>
                        <select name="jenis_bencana" class="form-control" id="jenisBencanaSelect" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Gempa">Gempa</option>
                            <option value="Banjir">Banjir</option>
                            <option value="Tsunami">Tsunami</option>
                            <option value="Kebakaran">Kebakaran</option>
                            <option value="Gunung Meletus">Gunung Meletus</option>
                            <option value="Tanah Longsor">Tanah Longsor</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto (Opsional)</label>
                        <input type="file" name="foto" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-outline-orange w-100">Simpan Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../inc/footer.php"; ?>
