<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Bahan Pembersih</title>
</head>
<body>
<div class="container">
    <h2>Edit Data Bahan Pembersih</h2>
    <form method="POST" action="{{ route('bahan.update', $bahan->id_bahan) }}">
        @csrf @method('PUT')
        <div 
        class="form-group"><label>Nama Barang:</label>
        <input type="text" name="nama_bahan" value="{{ $bahan->nama_bahan }}" required>
      </div>
        <div class="form-group">
            <label>Kategori:</label>
            <select name="kategori" required>
                <option
                 value="Deterjen" {{ $bahan->kategori == 'Deterjen' ? 'selected' : '' }}>Deterjen
                </option>
                <option 
                value="Pewangi" {{ $bahan->kategori == 'Pewangi' ? 'selected' : '' }}>Pewangi
                </option>
                <option
                 value="Pelembut" {{ $bahan->kategori == 'Pelembut' ? 'selected' : '' }}>Pelembut
                </option>
            </select>
        </div>
        <div 
        class="form-group"><label>Merek:</label>
        <input type="text" name="merek" value="{{ $bahan->merek }}" required>
      </div>
        <div 
        class="form-group"><label>Jumlah Stok:</label>
        <input type="number" name="stok" value="{{ $bahan->stok }}" required>
      </div>
        <div 
        class="form-group"><label>Satuan:</label>
        <input type="text" name="satuan" value="{{ $bahan->satuan }}" required>
      </div>
        <div class="form-group">
            <label>Supplier:</label>
            <select name="id_supplier" required>
                @foreach($supplier as $s) <option value="{{ $s->id_supplier }}"
                {{ $s->id_supplier == $bahan->id_supplier ? 'selected' : '' }}>{{ $s->nama_supplier }}
               </option> @endforeach
            </select>
        </div>
        <button type="submit" class="btn-update">Perbarui Data</button>
    </form>
    <a href="{{ route('bahan.index') }}" class="btn-kembali">&larr; Kembali</a>
</div>
</body>
<style>
        body { 
          font-family: Arial, sans-serif; 
          background-color: #0d5c9e; 
          padding: 20px; 
        }
        .container { 
          max-width: 500px; 
          background: #b3cde0; 
          padding: 25px; 
          border-radius: 8px; 
          margin: auto; 
        }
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
        .btn-update { 
          background: #28a745; 
          color: black; 
          border: none; 
          padding: 10px 15px; 
          cursor: pointer; 
          border-radius: 4px; 
          font-weight: bold; 
          width: 100%; }
        .btn-kembali { 
          display: inline-block; 
          margin-top: 10px; 
          color: #007bff; 
          text-decoration: none; 
          font-size: 14px; 
        }
    </style>
</html>