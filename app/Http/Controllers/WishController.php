<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wish; // Memanggil Eloquent Model Wish

class WishController extends Controller
{
    public function index(Request $request)
    {
        // Menangkap data input celengan dan pencarian dari form
        $total_tabungan = $request->filled('total_tabungan') ? (int)$request->total_tabungan : '';
        $cari = $request->query('cari');

        // Menghitung total harga otomatis untuk statistik atas
        $total_target = Wish::where('status', 'Belum Dibeli')->sum('harga');
        $total_terbeli = Wish::where('status', 'Sudah Dibeli')->sum('harga');

        // KODE YANG KAMU MINTA: Ambil semua data dari database
        if (!empty($cari)) {
            $wish = Wish::where('nama_barang', 'LIKE', "%{$cari}%")->get();
        } else {
            $wish = Wish::all(); 
        }

        // Dikembalikan ke index sambil mengirim data compact('wish')
        return view('index', compact('wish', 'total_tabungan', 'cari', 'total_target', 'total_terbeli'));
    }

    public function create()
    {
        return view('tambah');
    }
    
    public function store(Request $request)
    {
        $request->validate([
           'nama_barang' => 'required',
           'harga'       => 'required',
           'kategori'    => 'required',
        ]);

        $foto_baru = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $foto_baru = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $foto_baru);
        }

        Wish::create([
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'link'        => $request->link,
            'kategori'    => $request->kategori,
            'status'      => 'Belum Dibeli',
            'foto'        => $foto_baru,
        ]);
            
        return redirect('/wish')->with('sukses', 'Data barang impian berhasil ditambahkan!');
    }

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