<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Bahan Pembersih</title>
</head>
<body>
<div class="container">
    <h2>Tambah Bahan Pembersih Baru</h2>
    <form method="POST" action="{{ route('bahan.store') }}">
        @csrf
        <div 
        class="form-group"><label>Nama Bahan:</label><input type="text" name="nama_bahan" required>
      </div>
        <div class="form-group">
            <label>Kategori:</label>
            <select name="kategori" required>
                <option value="Deterjen">Deterjen</option>
                <option value="Pewangi">Pewangi</option><option value="Pelembut">Pelembut</option>
            </select>
        </div>
        <div 
        class="form-group">
        <label>Merek:</label><input type="text" name="merek" required>
      </div>
        <div 
        class="form-group"><label>Jumlah Stok:</label><input type="number" name="stok" required>
      </div>
        <div 
        class="form-group"><label>Satuan:</label><input type="text" name="satuan" required>
      </div>
        <div class="form-group">
            <label>Supplier:</label>
            <select name="id_supplier" required>
                @foreach($supplier as $s) <option value="{{ $s->id_supplier }}">
                  {{ $s->nama_supplier }}</option> @endforeach
            </select>
        </div>
        <button type="submit" class="btn-simpan">Simpan Data Bahan</button>
    </form>
    <a href="{{ route('bahan.index') }}" class="btn-kembali">&larr; Kembali</a>
</div>
</body>
<style>
        body { 
          font-family: Arial; 
          background-color:white; 
          padding: 20px; 
        }
        .container { 
          max-width: 500px; 
          background: #b3cde0; 
          padding: 25px; 
          border-radius: 8px; 
          margin: auto; }
        .form-group { 
          margin-bottom: 15px; 
        }
        label { 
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
        .btn-kembali { 
          display: inline-block; 
          margin-top: 15px; 
          color: white; 
          text-decoration: none; 
          font-size: 20px; 
          border-radius: 5px; 
          background: blue; 
          padding: 5px 10px;
        }
    </style>
</html>