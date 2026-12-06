<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Buku;

class BukuController extends Controller
{
    public function index(){
        $batas = 5;
        $jumlah_buku = Buku::count();
        $data_buku = Buku::orderBy('judul', 'asc')->paginate($batas);
        $no = $batas * ($data_buku->currentPage() - 1);

        return view('buku.index', compact('data_buku', 'no', 'jumlah_buku'));
    }
    public function create(){
        return view('buku.create');
    }
    public function store(Request $request){
        $request->validate([
            'judul'      => 'required|string',
            'penulis'    => 'required|string|max:30',
            'harga'      => 'required|numeric',
            'tgl_terbit' => 'required|date',
            'sampul'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $buku = new Buku();
        $buku->judul = $request->judul;
        $buku->penulis = $request->penulis;
        $buku->harga = $request->harga;
        $buku->tgl_terbit = $request->tgl_terbit;
        if ($request->hasFile('sampul')) {
            $buku->sampul = $request->file('sampul')->store('sampul', 'public');
        }
        $buku->save();

        return redirect('/buku')->with('pesan', 'Data Buku Berhasil di Simpan');
    }
    public function destroy($id){
        $buku = Buku::find($id);
        if ($buku->sampul) {
            Storage::disk('public')->delete($buku->sampul);
        }
        $buku->delete();

        return redirect('/buku')->with('pesan', 'Data Buku Berhasil di Hapus');
    }
    public function edit($id){
        $buku = Buku::find($id);

        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'judul'      => 'required|string',
            'penulis'    => 'required|string|max:30',
            'harga'      => 'required|numeric',
            'tgl_terbit' => 'required|date',
            'sampul'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $buku = Buku::find($id);
        $buku->judul = $request->judul;
        $buku->penulis = $request->penulis;
        $buku->harga = $request->harga;
        $buku->tgl_terbit = $request->tgl_terbit;
        if ($request->hasFile('sampul')) {
            if ($buku->sampul) {
                Storage::disk('public')->delete($buku->sampul);
            }
            $buku->sampul = $request->file('sampul')->store('sampul', 'public');
        }
        $buku->save();

        return redirect('/buku')->with('pesan', 'Data Buku Berhasil di Update');
    }
    public function search(Request $request){
        $batas = 5;
        $cari = $request->kata;
        $data_buku = Buku::where('judul', 'like', "%".$cari."%")
            ->orWhere('penulis', 'like', "%".$cari."%")
            ->paginate($batas)
            ->withQueryString();
        $jumlah_buku = $data_buku->total();
        $no = $batas * ($data_buku->currentPage() - 1);

        return view('buku.search', compact('jumlah_buku', 'data_buku', 'no', 'cari'));
    }
    public function listBuku()
    {
        $bukus = Buku::withCount('photos')->orderBy('judul')->paginate(12);

        return view('buku.list_buku', compact('bukus'));
    }
    public function galbuku($title)
    {
        $bukus = Buku::where('buku_seo', $title)->firstOrFail();
        $galeris = $bukus->photos()->orderBy('id', 'desc')->paginate(6);

        return view('buku.detail_buku', compact('bukus', 'galeris'));
    }
}