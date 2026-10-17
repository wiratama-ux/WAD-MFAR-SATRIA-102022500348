<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modul Bahan Pembersih - Laundry</title>
    <style> 
        body { /*semuanya */
         font-family: Arial; 
        background-color: #6497b1;
        margin: 0;
        padding: 100px; /*estetik ketengah*/
       }

        .container {/* kotaknya  */
         background: #bbdcf0;
         padding: 100px; 
         border-radius: 7px; 
         }

        h2 { color: black; }

        a.btn { /*difitur fiturnya */
          background: #6497b1; 
          color: black; 
          padding: 10px 12px; /*kanan kiri aja*/
          text-decoration: none; 
          border-radius: 70px; 
          font-size: 15px;
         }

        a.btn-danger { background: white; }/*warna bg dibuton hapus*/

        table { 
          width: 100%; 
          border-collapse: collapse; /* garis antar tabel */
          margin-top: 20px;
         }
        th, td {
          border: 1px solid #ddd; 
          padding: 10px; 
          text-align: left; 
        }
        th {
           background-color: white; 
           color: black; 
          }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
<div class="container">
    <h2>Stok PEMBERSIH ABAH LAUNDRY</h2>
    <a href="tambah.php" class="btn">+ Tambah Barang Baru</a>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Merek</th>
                <th>Stok</th>
                <th>Supplier</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php //ke tabel  sqlnya
            $query = "SELECT bahan_pembersih.*, supplier.nama_supplier 
                      FROM bahan_pembersih 
                      LEFT JOIN supplier ON bahan_pembersih.id_supplier = supplier.id_supplier";
            $result = mysqli_query($conn, $query);
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_bahan']) . "</td>";
                echo "<td>" . htmlspecialchars($row['kategori']) . "</td>";
                echo "<td>" . htmlspecialchars($row['merek']) . "</td>";
                echo "<td>" . htmlspecialchars($row['stok']) . " " . htmlspecialchars($row['satuan']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_supplier']) . "</td>";
                echo "<td>
                        <a href='edit.php?id=" . $row['id_bahan'] . //untuk fitur edit comingson
                        "' class='btn btn-warning'></a>
                        <a 
                        href='hapus.php?id=" . $row['id_bahan'] . //untuk fitur hapus masi gabisa lol
                        "' class='btn btn-danger' onclick='return confirm(\"Bener nih mau dihapus?\")'>Hapus
                        </a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>