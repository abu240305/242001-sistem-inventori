<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterLaporanRequest;
use App\Models\Permintaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(FilterLaporanRequest $request): View
    {
        $filters = $request->validated();
        $permintaans = $this->buildFilteredQuery($filters)->get();

        return view('laporan.index', compact('permintaans', 'filters'));
    }

    public function exportPdf(FilterLaporanRequest $request): Response
    {
        $filters = $request->validated();
        $permintaans = $this->buildFilteredQuery($filters)->get();

        $pdf = Pdf::loadView('laporan.pdf', [
            'permintaans' => $permintaans,
            'filters' => $filters,
            'printedAt' => now(),
            'printedBy' => $request->user()->name,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-permintaan-inventori-'.now()->format('Ymd-His').'.pdf');
    }

    private function buildFilteredQuery(array $filters): Builder
    {
        return Permintaan::with(['user', 'barangs', 'verifier', 'approver'])
            ->when(
                ! empty($filters['tanggal_mulai']),
                fn (Builder $q) => $q->whereDate('tanggal_permintaan', '>=', $filters['tanggal_mulai']),
            )
            ->when(
                ! empty($filters['tanggal_selesai']),
                fn (Builder $q) => $q->whereDate('tanggal_permintaan', '<=', $filters['tanggal_selesai']),
            )
            ->when(
                ! empty($filters['status']),
                fn (Builder $q) => $q->where('status', $filters['status']),
            )
            ->latest('tanggal_permintaan')
            ->latest('id');
    }
}
