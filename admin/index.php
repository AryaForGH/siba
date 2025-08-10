<?php
require_once "../inc/db.php";
require_once "../inc/auth_admin.php";
include "../inc/header.php";
?>

<div class="row">
    <div class="col-12 mb-4">
        <h3 class="text-orange">Dashboard Admin</h3>
        <p>Selamat datang, <strong class="text-orange"><?php echo $_SESSION['admin_name']; ?></strong>!  
           Berikut adalah daftar bencana yang telah terdata.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                   
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../inc/footer.php"; ?>
