<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-4 bg-white p-4 rounded shadow-sm">   

    @if(session('sukses'))
    <div class="alert alert-secondary" role="alert">
        {{ session('sukses') }}
    </div>
    @endif

    <div class="card p-3 mb-4 bg-light border">
        <form action="/wish" method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <label class="form-label small fw-bold mb-1">Masukkan Isi Celengan Saat Ini:</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" name="total_tabungan" placeholder="Contoh: 500000" value="{{ $total_tabungan }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold mb-1">Cari Nama Barang:</label>
                <input type="text" name="cari" class="form-control form-control-sm" placeholder="Masukkan kata kunci..." value="{{ $cari }}" />
            </div>
            <div class="col-md-3 align-self-end">
                <button type="submit" class="btn btn-sm btn-secondary w-100"> Cari</button>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-6">
            <div class="p-2 bg-danger-subtle border text-danger rounded">
                <span class="small fw-bold">TOTAL TARGET WISHLIST:</span>
                <h5 class="mb-0 fw-bold">Rp {{ number_format($total_target, 0, ',', '.') }}</h5>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-2 bg-success-subtle border text-success rounded">
                <span class="small fw-bold">TOTAL SUDAH TERBELI:</span>
                <h5 class="mb-0 fw-bold">Rp {{ number_format($total_terbeli, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>

    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h4>Daftar Keinginan (Belum Dibeli)</h4>
        <a href="/wish/create" class="btn btn-primary my-3">Tambah Data</a>
    </div>

    <table class="table table-striped table-bordered align-middle">
        <thead>
            <tr>
                <th scope="col" style="width: 5%">No</th>
                <th scope="col" style="width: 10%">Foto</th>
                <th scope="col">Nama Barang</th>
                <th scope="col">Harga</th>    
                <th scope="col">Kategori</th>    
                <th scope="col">Link Produk</th>   
                <th scope="col">Status</th> 
                <th scope="col" width="200px">Aksi</th>     
            </tr>
        </thead>
        <tbody>
            @php $no_belum = 1; @endphp
            @foreach($wish as $row)
                @if($row->status == 'Belum Dibeli')
                    @php
                        $cukup = ($total_tabungan !== '' && $total_tabungan >= $row->harga);
                    @endphp
                    <tr class="{{ $cukup ? 'table-success' : '' }}">
                        <td>{{ $no_belum++ }}</td>
                        <td>
                            @if($row->foto)
                                <img src="{{ asset('uploads/'.$row->foto) }}" width="60" height="60" style="object-fit: cover; border-radius: 5px;">
                            @else
                                <span class="text-muted small">No Photo</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold">{{ $row->nama_barang }}</div>
                            @if($total_tabungan !== '')
                                <span class="badge {{ $cukup ? 'bg-success' : 'bg-danger' }} mt-1" style="font-size: 10px;">
                                    {{ $cukup ? 'Uang Cukup' : 'Tabungan Kurang' }}
                                </span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                        <td>{{ $row->kategori }}</td>
                        <td>
                            @if($row->link)
                                <a href="{{ $row->link }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0">Buka Toko </a>
                            @else - @endif
                        </td>
                        <td>{{ $row->status }}  </td>
                        <td>
                            <a href="/wish/{{ $row->id }}/edit" class="btn btn-sm btn-warning">Edit</a> |
                            <form action="/wish/{{ $row->id }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <h4 class="mt-5 text-success"> Riwayat Pembelian (Sudah Dibeli)</h4>
    <table class="table table-striped table-bordered align-middle mt-3">
        <thead>
            <tr>
                <th scope="col" style="width: 5%">No</th>
                <th scope="col" style="width: 10%">Foto</th>
                <th scope="col">Nama Barang</th>
                <th scope="col">Harga Final</th>    
                <th scope="col">Kategori</th>    
                <th scope="col">Link Toko</th> 
                <th scope="col">Status</th>
                <th scope="col" width="200px">Aksi</th>     
            </tr>
        </thead>
        <tbody>
            @php $no_sudah = 1; @endphp
            @foreach($wish as $row)
                @if($row->status == 'Sudah Dibeli')
                    <tr>
                        <td>{{ $no_sudah++ }}</td>
                        <td>
                            @if($row->foto)
                                <img src="{{ asset('uploads/'.$row->foto) }}" width="60" height="60" style="object-fit: cover; border-radius: 5px;">
                            @else
                                <span class="text-muted small">No Photo</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $row->nama_barang }}</td>
                        <td class="text-success fw-bold">Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                        <td>{{ $row->kategori }}</td>
                        <td>
                            @if($row->link)
                                <a href="{{ $row->link }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0">Buka Toko </a>
                            @else - @endif
                        </td>
                        <td>{{ $row->status }}  </td>
                        <td>
                            <a href="/wish/{{ $row->id }}/edit" class="btn btn-sm btn-warning">Edit</a> |
                            <form action="/wish/{{ $row->id }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>