<?php
include 'connect.php';

// Cek apakah tombol simpan ditekan
if (isset($_POST['submit'])) { //fitur tambah data aja 
    $nama_bahan  = mysqli_real_escape_string($conn, $_POST['nama_bahan']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $merek       = mysqli_real_escape_string($conn, $_POST['merek']);
    $stok        = (int)$_POST['stok'];
    $satuan      = mysqli_real_escape_string($conn, $_POST['satuan']);
    $id_supplier = (int)$_POST['id_supplier'];

    // untuk memasukkan ke tabel sql
    $query = "INSERT INTO bahan_pembersih (nama_bahan, kategori, merek, stok, satuan, id_supplier) 
              VALUES ('$nama_bahan', '$kategori', '$merek', '$stok', '$satuan', '$id_supplier')";
    
    if (mysqli_query($conn, $query)) {
        // kalo sukses dialihkan kembali ke utama
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Bahan Pembersih - Laundry</title>
    <style>
        body {  /*font huruf dan background semuanya */
          font-family: Arial; 
          background-color:white; 
          padding: 20px; 
        }

        .container {
           max-width: 500px; 
           background: #b3cde0; 
           padding: 25px; 
           border-radius: 8px; 
           margin: auto; 
          }

        h2 { 
          color: #333; /*judulnya*/
          margin-top: 0; 
        }
        
        .form-group { margin-bottom: 15px; }

        label { /* */
          display: block; 
          margin-bottom: 5px; 
          font-weight: bold; 
          color: #555; 
        }

        input, select { 
          width: 100%; 
          padding: 10px; 
          box-sizing: border-box; 
          border: 1px solid #ccc; 
          border-radius: 4px; 
          font-size: 14px; 
        }
        .btn-simpan { 
          background: #28a745; 
          color: white; 
          border: none; 
          padding: 10px 15px; 
          cursor: pointer; 
          border-radius: 4px; 
          font-weight: bold; 
          font-size: 14px; 
          width: 100%; 
        }

        .btn-simpan:hover { background: #218838; }

        .btn-kembali {  /* kembali beranda */
          display: inline-block; 
          margin-top: 15px; 
          color: white; 
          text-decoration: none; 
          font-size: 20px;
          border-radius: 5px;
          background: blue; 
        }

        .btn-kembali:hover { text-decoration: underline; }

        .alert-error { 
          background: #f8d7da; 
          color: #721c24; 
          padding: 10px; 
          border-radius: 4px; 
          margin-bottom: 15px; 
        }
        
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Bahan Pembersih Baru</h2>

    <?php if (isset($error)) { echo "<div class='alert-error'>$error</div>"; } ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Nama Bahan:</label>
            <input type="text" name="nama_bahan" placeholder="Contoh: Deterjen Cair / Pewangi Melati" required>
        </div>

        <div class="form-group">
            <label>Kategori:</label>
            <select name="kategori" required>
                 <!--opsi merek dikategori-->
                <option value="">-- Pilih Kategori --</option>
                <option value="Deterjen">Deterjen</option>
                <option value="Pewangi">Pewangi</option>
                <option value="Pelembut">Pelembut</option>
            </select>
        </div>

        <div class="form-group"> 
            <label>Merek:</label>
            <input type="text" name="merek" placeholder="Contoh: Rinso, Downy, Molto" required>
        </div>

        <div class="form-group"> <!--input stok-->
            <label>Jumlah Stok:</label>
            <input type="number" name="stok" placeholder="Contoh: 10" min="0" required>
        </div>

        <div class="form-group">
            <label>Satuan:</label>
            <input type="text" name="satuan" placeholder="Contoh: Liter, Kg, Botol" required>
        </div>

        <div class="form-group">
            <label>Supplier:</label>
            <select name="id_supplier" required>
                <option value="">-- Pilih Supplier --</option>
                <?php
                // ambil  data supplier dari database
                $supplier_query = mysqli_query($conn, "SELECT * FROM supplier");
                while ($s = mysqli_fetch_assoc($supplier_query)) {
                    echo "<option value='" . $s['id_supplier'] . "'>" . htmlspecialchars($s['nama_supplier']) . "</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" name="submit" class="btn-simpan">Simpan Data Bahan</button>
    </form>

    <a href="index.php" class="btn-kembali">&larr; Kembali ke Beranda</a>
</div>
</body>
</html>