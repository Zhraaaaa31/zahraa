<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-4 bg-white p-4 rounded shadow-sm" style="max-width: 700px;">
    <h4>Tambah Data Barang Impian</h4>
    <hr>
    
    <form action="/wish" method="post" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" id="nama_barang" placeholder="Masukkan nama barang" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" placeholder="Masukkan harga barang" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Link Toko (Opsional)</label>
            <input type="url" name="link" class="form-control" placeholder="https://example.com">
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="MakeUp & Skincare">MakeUp & Skincare</option>
                <option value="Aksesoris & Pakaian">Aksesoris & Pakaian</option>
                <option value="Gadget & Elektronik">Gadget & Elektronik</option>
                <option value="Keperluan Lainnya">Keperluan Lainnya</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Barang</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="/wish" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>