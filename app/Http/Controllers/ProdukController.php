<?php

namespace App\Http\Controllers;

use App\Services\ProdukService;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    protected $produkService;

    public function __construct(ProdukService $produkService)
    {
        $this->produkService = $produkService;
    }

    /**
     * Display a listing of all products
     */
    public function index()
    {
        $search = request('search');
        $produk = $this->produkService->getPaginatedProduk($search);
        return view('produk', compact('produk'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create()
    {
        return view('produk.create');
    }

    /**
     * Store a newly created product in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'warna' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
        ]);

        $this->produkService->createProduk($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Display the specified product
     */
    public function show($id)
    {
        $produk = $this->produkService->getProdukById($id);
        return view('produk.show', compact('produk'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit($id)
    {
        $produk = $this->produkService->getProdukById($id);
        return view('produk.edit', compact('produk'));
    }

    /**
     * Update the specified product in storage
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'warna' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
        ]);

        $this->produkService->updateProduk($id, $validated);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Remove the specified product from storage
     */
    public function destroy($id)
    {
        $this->produkService->deleteProduk($id);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    /**
     * Delete all products
     */
    public function deleteAll()
    {
        try {
            $this->produkService->deleteAllProduk();
            return redirect()->route('produk.index')
                ->with('success', 'Semua produk berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('produk.index')
                ->with('error', 'Gagal menghapus semua produk: ' . $e->getMessage());
        }
    }
}
