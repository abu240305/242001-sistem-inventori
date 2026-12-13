<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $barangs = Barang::with(['kategori', 'supplier'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('kategori_id'), fn ($query) => $query->where('kategori_id', $request->integer('kategori_id')))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();

        return view('barangs.index', compact('barangs', 'kategoris', 'suppliers'));
    }

    public function create(): View
    {
        $kategoris = Kategori::orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();

        return view('barangs.create', compact('kategoris', 'suppliers'));
    }

    public function store(StoreBarangRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barangs', 'public');
        }

        Barang::create($data);

        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function show(Barang $barang): View
    {
        $barang->load(['kategori', 'supplier']);

        return view('barangs.show', compact('barang'));
    }

    public function edit(Barang $barang): View
    {
        $kategoris = Kategori::orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();

        return view('barangs.edit', compact('barang', 'kategoris', 'suppliers'));
    }

    public function update(UpdateBarangRequest $request, Barang $barang): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $data['foto'] = $request->file('foto')->store('barangs', 'public');
        }

        $barang->update($data);

        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->permintaans()->withTrashed()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat permintaan.');
        }

        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil dihapus.');
    }
}
