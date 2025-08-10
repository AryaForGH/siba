<?php
require_once "../inc/auth_admin.php"; 
require_once "../inc/db.php";

// Pastikan ada parameter ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: data_bencana.php?msg=invalid_id");
    exit;
}

$id_bencana = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT foto FROM bencana WHERE id_bencana = ?");
$stmt->bind_param("i", $id_bencana);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {

    header("Location: data_bencana.php?msg=not_found");
    exit;
}

$row = $result->fetch_assoc();

if (!empty($row['foto'])) {
    $file_path = "../assets/images/bencana/" . $row['foto'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }
}

$stmt = $conn->prepare("DELETE FROM bencana WHERE id_bencana = ?");
$stmt->bind_param("i", $id_bencana);

if ($stmt->execute()) {
    header("Location: data_bencana.php?msg=deleted");
} else {
    header("Location: data_bencana.php?msg=error");
}

$stmt->close();
$conn->close();
exit;
?>
