<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modul Bahan Pembersih - Laundry</title>
</head>
<body>
<div class="container">
    <h2>Stok Pembersih ABAH LAUNDRY</h2>
    <a href="{{ route('bahan.create') }}" class="btn">+ Tambah Barang Baru</a>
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
            @foreach($bahan as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama_bahan }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->merek }}</td>
                <td>{{ $item->stok }} {{ $item->satuan }}</td>
                <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                <td>
                    <a href="{{ route('bahan.edit', $item->id_bahan) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('bahan.destroy', $item->id_bahan) }}" method="POST" 
                    style="display:inline;" onsubmit="return confirm('Bener nih mau dihapus?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
<style> 
        body { 
        font-family: Arial; 
        background-color: #6497b1; 
        margin: 0; padding: 100px; 
       }
        .container { 
          background: #bbdcf0; 
          padding: 100px; 
          border-radius: 7px; 
        }
        h2 { color: black; }
        a.btn { 
          background: #6497b1; 
          color: black; 
          padding: 10px 12px; 
          text-decoration: none; 
          border-radius: 70px; 
          font-size: 15px; }
        a.btn-warning { 
          background: #ffc107; 
          border-radius: 4px; 
          padding: 5px 10px; }
        .btn-danger { 
          background: white; 
          border-radius: 4px; 
          padding: 5px 10px; 
          border: none; 
          cursor: pointer; 
          color: black; 
          text-decoration: none; 
          font-size: 15px;}
        table {
          width: 100%; 
          border-collapse: collapse; 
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
        tr:nth-child(even) 
        { background-color: #f9f9f9; }
    </style>
</html>
