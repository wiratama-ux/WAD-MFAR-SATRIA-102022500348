<?php
include 'connect.php';
//Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query_hapus = "DELETE FROM bahan_pembersih WHERE id_bahan = '$id'";
    
    if (mysqli_query($conn, $query_hapus)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
}
?>