<?php
include "connection.php"; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];


    $sql = "DELETE FROM film WHERE id = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . $stmt->error;
    }

    $stmt->close();
    $koneksi->close();
} else {
    echo "ID tidak ditemukan.";
}
?>