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
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('sukses') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Celengan Tabungan -->
    <form action="/" method="GET" class="mb-4">
        @if($cari_belum) <input type="hidden" name="cari_belum" value="{{ $cari_belum }}"> @endif
        @if($cari_sudah) <input type="hidden" name="cari_sudah" value="{{ $cari_sudah }}"> @endif

        <div class="card mb-3 text-white shadow-lg" style="background-color: #3b82f6; border-radius: 12px;">
            <div class="d-flex align-items-center py-3 px-3">
                <img src="{{ asset('img/piggy.png') }}" width="50" height="50" alt="Celengan" onerror="this.style.display='none'">
                <div class="ms-3 w-100">
                    <div class="small fw-bold text-uppercase" style="letter-spacing: 0.5px;">
                        Isi celengan saat ini :
                    </div>
                    <div class="input-group mt-2">
                        <span class="input-group-text bg-light text-dark fw-bold">Rp</span>
                        <input type="number" 
                               class="form-control" 
                               name="total_tabungan" 
                               id="input-celengan"
                               placeholder="Contoh: 500000" 
                               value="{{ $total_tabungan }}"
                               oninput="this.form.submit()">
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Hitung Total -->
    <div class="row g-3 mb-4 text-center">
        <div class="col-md-6">
            <div class="p-2" style="background-color: #FAEEDA; border: 2px solid #FAC775; border-radius: 10px;">
                <span class="small fw-bold">TOTAL TARGET WISHLIST:</span>
                <h5 class="mb-0 fw-bold">Rp {{ number_format($total_target, 0, ',', '.') }}</h5>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-2" style="color:#0B5345; background-color: #E1F5EE; border: 2px solid #9FE1CB; border-radius: 10px;">
                <span class="small fw-bold">TOTAL SUDAH TERBELI:</span>
                <h5 class="mb-0 fw-bold">Rp {{ number_format($total_terbeli, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>

    <hr>

    <!-- Section: Belum Dibeli -->
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h4>Daftar Keinginan (Belum Dibeli)</h4>
    </div>
    
    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mb-3">
        <form action="/" method="GET" class="flex-grow-1" style="max-width: 400px;">
            @if($total_tabungan !== '') <input type="hidden" name="total_tabungan" value="{{ $total_tabungan }}"> @endif
            @if($cari_sudah) <input type="hidden" name="cari_sudah" value="{{ $cari_sudah }}"> @endif
            
            <div class="input-group">
                <input type="text" name="cari_belum" class="form-control" placeholder="Cari barang..." value="{{ $cari_belum }}">
                <button class="btn btn-primary px-4" type="submit">Cari</button>
            </div>
        </form>
        <a href="/wish/create" class="btn btn-warning text-white fw-semibold d-flex align-items-center justify-content-center gap-1" style="background-color: #F79473; border: none;">
            ➕ Tambah Keinginan
        </a>    
    </div>

    <div class="row d-flex justify-content-start">
    @forelse($wish_belum as $row)
        @php
            $cukup = ($total_tabungan !== '' && $total_tabungan >= $row->harga);
        @endphp
        <div class="col-md-4 col-lg-3 mb-4"> 
            <div class="card h-100 {{ $cukup ? 'border-success border-2' : '' }}">             
                @if($row->foto)
                    <img src="{{ asset('uploads/'.$row->foto) }}" class="card-img-top" style="height: 180px; object-fit: cover;">                  
                @endif             
                <div class="card-body d-flex flex-column">  
                    <h5 class="card-title fw-bold text-truncate">{{ $row->nama_barang }}</h5>    
                    @if($total_tabungan !== '')
                        <div>
                            <span class="badge {{ $cukup ? 'bg-success' : 'bg-danger' }} mb-2">
                                {{ $cukup ? 'Uang Cukup' : 'Tabungan Kurang' }}
                            </span>
                        </div>
                    @endif   
                    <h6 class="card-text text-primary fw-bold">Rp {{ number_format($row->harga, 0, ',', '.') }}</h6>
                    <p class="card-text small mb-1">Kategori: {{ $row->kategori }}</p>
                    <p class="card-text mb-3"><span class="badge bg-secondary">{{ $row->status }}</span></p>    
                    <div class="mt-auto">
                        @if($row->link)
                            <a href="{{ $row->link }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 mb-2">Buka Toko 🔗</a>
                        @endif     
                        <div class="d-flex gap-2">
                            <a href="/wish/{{ $row->id }}/edit" class="btn btn-sm btn-warning flex-grow-1">Edit</a>      
                            <form action="/wish/{{ $row->id }}" method="POST" class="d-inline flex-grow-1" onsubmit="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted py-4">
            Belum ada barang impian yang dicatat.
        </div>
    @endforelse
    </div>

    <hr>

    <!-- Section: Sudah Dibeli -->
    <h4 class="mt-5 text-success">Riwayat Pembelian (Sudah Dibeli)</h4>
    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mb-3">
        <form action="/" method="GET" class="flex-grow-1" style="max-width: 400px;">
            @if($total_tabungan !== '') <input type="hidden" name="total_tabungan" value="{{ $total_tabungan }}"> @endif
            @if($cari_belum) <input type="hidden" name="cari_belum" value="{{ $cari_belum }}"> @endif

            <div class="input-group">
                <input type="text" name="cari_sudah" class="form-control" placeholder="Cari barang..." value="{{ $cari_sudah }}">
                <button class="btn btn-primary px-4" type="submit">Cari</button>
            </div>
        </form>
    </div>

    <div class="row d-flex justify-content-start">
    @forelse($wish_sudah as $row)
        <div class="col-md-4 col-lg-3 mb-4">
             <div class="card h-100 border-success">  
                @if($row->foto)
                    <img src="{{ asset('uploads/'.$row->foto) }}" class="card-img-top" style="height: 180px; object-fit: cover;">                  
                @endif            
                <div class="card-body d-flex flex-column"> 
                    <h5 class="card-title fw-bold text-truncate">{{ $row->nama_barang }}</h5>     
                    <h6 class="card-text text-primary fw-bold">Rp {{ number_format($row->harga, 0, ',', '.') }}</h6>
                    <p class="card-text small mb-1">Kategori: {{ $row->kategori }}</p>
                    <p class="card-text mb-3"><span class="badge bg-success">{{ $row->status }}</span></p>    
                    <div class="mt-auto">
                        @if($row->link)
                            <a href="{{ $row->link }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 mb-2">Buka Toko 🔗</a>
                        @endif     
                    </div>
                </div>
             </div>
         </div> 
    @empty
        <div class="col-12 text-center text-muted py-4">
            Belum ada riwayat barang yang dibeli.
        </div>
    @endforelse
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const inputCelengan = document.getElementById('input-celengan');
    if (inputCelengan && document.activeElement === inputCelengan) {
        const val = inputCelengan.value;
        inputCelengan.value = '';
        inputCelengan.value = val;
    }
</script>
</body>
</html>