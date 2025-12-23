<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\ProdukModel;
use App\Models\ArtikelModel;
use Illuminate\Http\Request;
use App\Models\KomentarModel;
use App\Models\KeranjangModel;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $artikel = ArtikelModel::orderBy('idartikel', 'DESC')->limit(6)->get();
        $produk = ProdukModel::with(['produkdetail'])->limit(6)->get();
        
        return response()->json([
            'artikel' => $artikel,
            'produk' => $produk
        ]);
    }

    public function artikeldetail($idartikel)
    {
        $artikel = ArtikelModel::with('komentar.user')->findOrFail($idartikel);
        $artikellain = ArtikelModel::where('idartikel', '!=', $idartikel)
            ->orderBy('idartikel', 'DESC')
            ->take(5)
            ->get();

        return response()->json([
            'artikel' => $artikel,
            'artikellain' => $artikellain
        ]);
    }

    public function komentarsimpan(Request $request)
    {
        $request->validate([
            'idartikel' => 'required',
            'isi' => 'required',
        ]);

        $komentar = KomentarModel::create([
            'idartikel' => $request->idartikel,
            'iduser' => Auth::id(),
            'isi' => $request->isi,
            'tanggal' => now(),
        ]);

        return response()->json([
            'success' => true,
            'komentar' => $komentar->load('user')
        ]);
    }

    public function produkdetail($idproduk)
    {
        $produk = ProdukModel::with('produkdetail')->findOrFail($idproduk);
        $harga_min = $produk->produkdetail->min('harga');
        $harga_max = $produk->produkdetail->max('harga');

        return response()->json([
            'produk' => $produk,
            'harga_min' => $harga_min,
            'harga_max' => $harga_max
        ]);
    }

    public function cartsimpan(Request $request)
    {
        $request->validate([
            'idproduk' => 'required|exists:produk,idproduk',
            'jumlah' => 'required|integer|min:1'
        ]);

        $cartItem = KeranjangModel::firstOrNew([
            'iduser' => Auth::id(),
            'idproduk' => $request->idproduk,
        ]);

        if ($cartItem->exists) {
            $cartItem->jumlah += $request->jumlah;
        } else {
            $cartItem->jumlah = $request->jumlah;
        }

        $cartItem->save();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dimasukkan ke keranjang'
        ]);
    }

    public function keranjang()
    {
        $cartItems = KeranjangModel::where('iduser', Auth::id())
            ->with('produk.produkdetail')
            ->get();

        $total = $this->calculateTotal($cartItems);

        return response()->json([
            'cart_items' => $cartItems,
            'total' => $total
        ]);
    }

    public function keranjangupdate(Request $request)
    {
        $request->validate([
            'idproduk' => 'required',
            'jumlah' => 'required|integer|min:0'
        ]);

        if ($request->jumlah == 0) {
            KeranjangModel::where('iduser', Auth::id())
                ->where('idproduk', $request->idproduk)
                ->delete();
        } else {
            $cartItem = KeranjangModel::where('iduser', Auth::id())
                ->where('idproduk', $request->idproduk)
                ->first();

            if ($cartItem) {
                $cartItem->jumlah = $request->jumlah;
                $cartItem->save();
            }
        }

        $updatedCartItems = KeranjangModel::where('iduser', Auth::id())
            ->with('produk.produkdetail')
            ->get();

        return response()->json([
            'success' => true,
            'total' => $this->calculateTotal($updatedCartItems),
            'cart_items' => $updatedCartItems
        ]);
    }

    public function keranjanghapus($idproduk)
    {
        KeranjangModel::where('iduser', Auth::id())
            ->where('idproduk', $idproduk)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus dari keranjang'
        ]);
    }

    public function keranjangtotal()
    {
        $cartItems = KeranjangModel::where('iduser', Auth::id())
            ->with('produk.produkdetail')
            ->get();
            
        return response()->json([
            'total' => $this->calculateTotal($cartItems)
        ]);
    }

    // ... calculateTotal method remains the same
}