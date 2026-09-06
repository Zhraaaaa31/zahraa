<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wish;
use Illuminate\Support\Facades\File;

class WishController extends Controller
{
    public function index(Request $request)
    {
        $total_tabungan = $request->filled('total_tabungan') ? (int)$request->total_tabungan : '';
        $cari_belum = $request->input('cari_belum');
        $cari_sudah = $request->input('cari_sudah');

        $total_target = Wish::where('status', 'Belum Dibeli')->sum('harga');
        $total_terbeli = Wish::where('status', 'Sudah Dibeli')->sum('harga');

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
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $namaFoto = null;

        // Priority 1: Jika user upload file secara manual
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $namaFoto);
        } 
        // Priority 2: Scraping gambar dari link jika foto manual kosong
        elseif ($request->link) {
            try {
                $embed = new \Embed\Embed();
                $info = $embed->get($request->link);
                
                if ($info->image) {
                    $imageUrl = (string)$info->image;
                    $contents = @file_get_contents($imageUrl);
                    
                    if ($contents !== false) {
                        $extension = pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
                        $namaFoto = time() . '_embed.' . $extension;
                        File::put(public_path('uploads/' . $namaFoto), $contents);
                    }
                }
            } catch (\Exception $e) {
                $namaFoto = null;
            }
        }

        Wish::create([
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'kategori'    => $request->kategori,
            'link'        => $request->link,
            'foto'        => $namaFoto,
            'status'      => 'Belum Dibeli',
        ]);

        return redirect('/')->with('sukses', 'Wishlist berhasil ditambahkan!');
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
            'harga'       => 'required|numeric',
            'kategori'    => 'required',
            'status'      => 'required',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $wish = Wish::findOrFail($id);
        $namaFoto = $wish->foto;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $namaFoto);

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
            'foto'        => $namaFoto,
        ]);

        return redirect('/')->with('sukses', 'Data barang impian berhasil diubah!');
    }

    public function destroy($id)
    {
        $wish = Wish::findOrFail($id);
        
        if ($wish->foto && file_exists(public_path('uploads/' . $wish->foto))) {
            unlink(public_path('uploads/' . $wish->foto));
        }

        $wish->delete();

        return redirect('/')->with('sukses', 'Data barang impian berhasil dihapus!');
    }
}