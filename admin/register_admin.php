<?php
require_once "../inc/db.php";
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $nama_lengkap = trim(mysqli_real_escape_string($conn, $_POST['nama_lengkap']));
    $password_plain = $_POST['password'];

    if (empty($username) || empty($nama_lengkap) || empty($password_plain)) {
        $message = "<div class='alert alert-danger'>Semua field wajib diisi!</div>";
    } else {
        // Cek apakah username sudah ada
        $check = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) {
            $message = "<div class='alert alert-danger'>Username sudah digunakan!</div>";
        } else {
            // Hash password
            $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

            $sql = "INSERT INTO admin (username, password, nama_lengkap, foto) 
                    VALUES ('$username', '$password_hashed', '$nama_lengkap', 'default.jpg')";
            if (mysqli_query($conn, $sql)) {
                $message = "<div class='alert alert-success'>Admin baru berhasil dibuat! 
                            Silakan <a href='login.php'>login</a>.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Gagal membuat admin: " . mysqli_error($conn) . "</div>";
            }
        }
    }
}

include "../inc/header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 text-center">
                <h4 class="mb-0 text-orange">Setup Admin Pertama</h4>
            </div>
            <div class="card-body">
                <?= $message; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-outline-orange w-100">Buat Admin</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "../inc/footer.php"; ?>
