<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wish;

class WishController extends Controller
{
    public function index(Request $request)
    {
        // Menangkap data input celengan dan pencarian dari form
        $total_tabungan = $request->filled('total_tabungan') ? (int)$request->total_tabungan : '';
      
        // Menangkap data pencarian
        $cari_belum = $request->input('cari_belum');
        $cari_sudah = $request->input('cari_sudah');

        // Menghitung total harga otomatis untuk statistik atas
        $total_target = Wish::where('status', 'Belum Dibeli')->sum('harga');
        $total_terbeli = Wish::where('status', 'Sudah Dibeli')->sum('harga');

        //  Ambil semua data dari database
     $query_belum = Wish::where('status', 'Belum Dibeli');
    if (!empty($cari_belum)) {
        $query_belum->where('nama_barang', 'LIKE', "%{$cari_belum}%");
    }
    $wish_belum = $query_belum->get();

    $query_sudah = Wish::where('status', 'Sudah Dibeli');
    if (!empty($cari_sudah)) {
        $query_sudah->where('nama_barang', 'LIKE', "%{$cari_sudah}%");
    }
    $wish_sudah = $query_sudah->get();
    $wish = $wish_belum->merge($wish_sudah);

        // Dikembalikan ke index sambil mengirim data compact('wish')
        return view('index', compact('wish_belum', 'wish_sudah', 'total_tabungan', 'cari_belum', 'cari_sudah', 'total_target', 'total_terbeli'));
    }

    public function create()
    {
        return view('tambah');
    }

   public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'kategori'    => 'required',
            'link'        => 'nullable|url',
        ]);

        $fotoUrl = null;

        // Jika user mengisi kolom link toko, kita ambil gambarnya otomatis
        if ($request->link) {
            try {
                // Menambahkan backslash \ memastikan Laravel mencari ke folder global vendor
                $embed = new \Embed\Embed();
                $info = $embed->get($request->link);
                
                // Mengambil URL gambar utama dari link tersebut
                if ($info->image) {
                    $fotoUrl = (string)$info->image; 
                }
            } catch (\Exception $e) {
                // Jika gagal mengambil data/diblokir e-commerce, set null agar tidak crash
                $fotoUrl = null; 
            }
        }

        // Simpan ke database
        $wish = new Wish();
        $wish->nama_barang = $request->nama_barang;
        $wish->harga = $request->harga;
        $wish->kategori = $request->kategori;
        $wish->link = $request->link;
        $wish->foto = $fotoUrl; 
        $wish->status = 'Belum Dibeli';
        $wish->save();

        return redirect('/')->with('sukses', 'Wishlist berhasil ditambahkan otomatis dengan gambar!');
    }
    
    // public function store(Request $request)
    // {
    //     $request->validate([
    //        'nama_barang' => 'required',
    //        'harga'       => 'required',
    //        'kategori'    => 'required',
    //     ]);

    //     $foto_baru = null;
    //     if ($request->hasFile('foto')) {
    //         $file = $request->file('foto');
    //         $foto_baru = time() . "_" . $file->getClientOriginalName();
    //         $file->move(public_path('uploads'), $foto_baru);
    //     }

    //     Wish::create([
    //         'nama_barang' => $request->nama_barang,
    //         'harga'       => $request->harga,
    //         'link'        => $request->link,
    //         'kategori'    => $request->kategori,
    //         'status'      => 'Belum Dibeli',
    //         'foto'        => $foto_baru,
    //     ]);
            
    //     return redirect('/wish')->with('sukses', 'Data barang impian berhasil ditambahkan!');
    // }

    public function edit($id)
    {
        $wish = Wish::findOrFail($id);
        return view('edit', compact('wish'));
    }

    public function update(Request $request, $id) 
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga'       => 'required',
            'kategori'    => 'required',
            'status'      => 'required',
        ]);

        $wish = Wish::findOrFail($id);
        $foto_baru = $wish->foto;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $foto_baru = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $foto_baru);

            if ($wish->foto && file_exists(public_path('uploads/' . $wish->foto))) {
                unlink(public_path('uploads/' . $wish->foto));
            }
        }

        $wish->update([
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'link'        => $request->link,
            'kategori'    => $request->kategori,
            'status'      => $request->status,
            'foto'        => $foto_baru,
        ]);

        return redirect('/wish')->with('sukses', 'Data barang impian berhasil diubah!');
    }

    public function destroy($id)
    {
        $wish = Wish::findOrFail($id);
        
        if ($wish->foto && file_exists(public_path('uploads/' . $wish->foto))) {
            unlink(public_path('uploads/' . $wish->foto));
        }

        $wish->delete();

        return redirect('/wish')->with('sukses', 'Data barang impian berhasil dihapus!');
    }
}