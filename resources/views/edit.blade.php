<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-4 bg-white p-4 rounded shadow-sm" style="max-width: 700px;">
    <h4>Edit Data Barang Impian</h4>
    <hr>
    
    <form action="/wish/{{$wish->id}}" method="post" enctype="multipart/form-data">
        @csrf 
        @method('PUT')
        
        <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" id="nama_barang" value="{{$wish->nama_barang}}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="{{$wish->harga}}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Link Toko</label>
            <input type="url" name="link" class="form-control" value="{{$wish->link}}">
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="MakeUp & Skincare" {{ $wish->kategori == 'MakeUp & Skincare' ? 'selected' : '' }}>MakeUp & Skincare</option>
                <option value="Aksesoris & Pakaian" {{ $wish->kategori == 'Aksesoris & Pakaian' ? 'selected' : '' }}>Aksesoris & Pakaian</option>
                <option value="Gadget & Elektronik" {{ $wish->kategori == 'Gadget & Elektronik' ? 'selected' : '' }}>Gadget & Elektronik</option>
                <option value="Keperluan Lainnya" {{ $wish->kategori == 'Keperluan Lainnya' ? 'selected' : '' }}>Keperluan Lainnya</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Status Pembelian</label>
            <select name="status" class="form-select" required>
                <option value="Belum Dibeli" {{ $wish->status == 'Belum Dibeli' ? 'selected' : '' }}>Belum Dibeli</option>
                <option value="Sudah Dibeli" {{ $wish->status == 'Sudah Dibeli' ? 'selected' : '' }}>Sudah Dibeli</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Barang</label>
            <input type="file" name="foto" class="form-control mb-2">
            @if($wish->foto)
                <p class="text-muted small">File saat ini: <code>{{ $wish->foto }}</code></p>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="/wish" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>