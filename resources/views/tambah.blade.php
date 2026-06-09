<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        /* CSS Tambahan untuk memperhalus fokus elemen input */
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }
    </style>
</head>
<body class="bg-light d-flex justify-content-center align-items-center min-vh-100">

<div class="container bg-white p-4 p-md-5 rounded shadow" style="max-width: 600px; border-radius: 16px !important;">
    <div class="text-center mb-4">
        <h4 class="fw-bold text-dark mb-1">Tambah Data Barang Impian</h4>
    </div>
    
    <form action="/wish" method="post" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label for="nama_barang" class="form-label small fw-bold text-secondary">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" id="nama_barang" placeholder="Masukkan nama barang" required>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Harga</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-muted fw-bold">Rp</span>
                <input type="number" name="harga" class="form-control" placeholder="Masukkan harga barang" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Link Toko (Opsional)</label>
            <input type="url" name="link" class="form-control" placeholder="https://example.com">
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Kategori</label>
            <select name="kategori" class="form-select" required>
                <option value="MakeUp & Skincare">MakeUp & Skincare</option>
                <option value="Aksesoris & Pakaian">Aksesoris & Pakaian</option>
                <option value="Gadget & Elektronik">Gadget & Elektronik</option>
                <option value="Keperluan Lainnya">Keperluan Lainnya</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-secondary">Foto Barang</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary fw-bold py-2" style="background-color: #3b82f6; border: none;">Simpan Wishlist</button>
            <a href="/wish" class="btn btn-light text-secondary fw-bold py-2">Batal</a>
        </div>
    </form>
</div>

</body>
</html>