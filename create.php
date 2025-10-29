<?php
include "connection.php";

$judul = $_POST['judul'];
$genre = $_POST['genre'];
$sutradara = $_POST['sutradara'];
$tahun = $_POST['tahun'];

if(!$koneksi){
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    $sql = "INSERT INTO film (judul, genre, sutradara, tahun) VALUES (?, ?, ?, ?)";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssss", $judul, $genre, $sutradara, $tahun);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan data: " . $stmt->error;
    }

    $stmt->close();
    $koneksi->close();

?>