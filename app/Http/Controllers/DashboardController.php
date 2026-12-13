<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Permintaan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $permintaanQuery = Permintaan::query()
            ->with(['user', 'barangs'])
            ->latest('tanggal_permintaan')
            ->latest('id');

        if ($user->hasRole(User::ROLE_STAFF)) {
            $permintaanQuery->where('user_id', $user->id);
        }

        $recentPermintaans = (clone $permintaanQuery)->limit(5)->get();

        $stats = [
            'total_barang' => Barang::count(),
            'total_stok' => Barang::sum('stok'),
            'stok_menipis' => Barang::where('stok', '<=', 5)->count(),
            'total_kategori' => Kategori::count(),
            'total_supplier' => Supplier::count(),
            'permintaan_diajukan' => (clone $permintaanQuery)->where('status', Permintaan::STATUS_DIAJUKAN)->count(),
            'permintaan_diverifikasi' => (clone $permintaanQuery)->where('status', Permintaan::STATUS_DIVERIFIKASI)->count(),
            'permintaan_disetujui' => (clone $permintaanQuery)->where('status', Permintaan::STATUS_DISETUJUI)->count(),
            'permintaan_selesai' => (clone $permintaanQuery)->where('status', Permintaan::STATUS_SELESAI)->count(),
            'permintaan_pengembalian' => (clone $permintaanQuery)->where('status', Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN)->count(),
            'permintaan_dikembalikan' => (clone $permintaanQuery)->where('status', Permintaan::STATUS_DIKEMBALIKAN)->count(),
        ];

        $stokMenipis = Barang::with(['kategori', 'supplier'])
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->limit(5)
            ->get();

        $barangs = Barang::with('kategori')
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('dashboard', compact('user', 'stats', 'recentPermintaans', 'stokMenipis', 'barangs'));
    }
}
