<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePermintaanRequest;
use App\Http\Requests\UpdateStatusPermintaanRequest;
use App\Models\Barang;
use App\Models\Permintaan;
use App\Models\User;
use App\Services\PermintaanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PermintaanController extends Controller
{
    public function __construct(
        private readonly PermintaanService $permintaanService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Permintaan::class);

        $user = $request->user();
        $showTrashed = $user->hasRole(User::ROLE_ADMIN) && $request->boolean('trashed');

        $query = Permintaan::with(['user', 'barangs', 'verifier', 'approver'])
            ->when($showTrashed, fn ($q) => $q->onlyTrashed())
            ->when($user->hasRole(User::ROLE_STAFF), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->latest('tanggal_permintaan')
            ->latest('id');

        $permintaans = $query->paginate(10)->withQueryString();

        return view('permintaans.index', compact('permintaans', 'showTrashed'));
    }

    public function create(): View
    {
        $this->authorize('create', Permintaan::class);

        $barangs = Barang::with('kategori')
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('permintaans.create', compact('barangs'));
    }

    public function store(StorePermintaanRequest $request): RedirectResponse
    {
        $permintaan = $this->permintaanService->createPermintaan(
            $request->user(),
            $request->validated(),
            $request->file('berkas_pendukung'),
        );

        return redirect()
            ->route('permintaans.show', $permintaan)
            ->with('success', "Permintaan {$permintaan->kode_permintaan} berhasil diajukan.");
    }

    public function show(Permintaan $permintaan): View
    {
        $this->authorize('view', $permintaan);

        $permintaan->load(['user', 'barangs.kategori', 'verifier', 'approver']);

        return view('permintaans.show', compact('permintaan'));
    }

    public function updateStatus(UpdateStatusPermintaanRequest $request, Permintaan $permintaan): RedirectResponse
    {
        $aksi = $request->validated('aksi');

        $ability = match ($aksi) {
            'verifikasi' => 'verify',
            'setujui', 'tolak' => 'decide',
            'selesai' => 'complete',
        };

        $this->authorize($ability, $permintaan);

        $updated = $this->permintaanService->transitionStatus(
            $permintaan,
            $request->user(),
            $aksi,
            $request->validated('catatan_verifikasi'),
        );

        return redirect()
            ->route('permintaans.show', $updated)
            ->with('success', "Status permintaan berhasil diperbarui menjadi '{$updated->status}'.");
    }

    public function downloadBerkas(Permintaan $permintaan): StreamedResponse
    {
        $this->authorize('view', $permintaan);

        if (! $permintaan->berkas_pendukung || ! Storage::disk('local')->exists($permintaan->berkas_pendukung)) {
            abort(404, 'Berkas pendukung tidak ditemukan.');
        }

        return Storage::disk('local')->download($permintaan->berkas_pendukung);
    }

    public function destroy(Permintaan $permintaan): RedirectResponse
    {
        $this->authorize('delete', $permintaan);

        $this->permintaanService->deletePermintaan($permintaan);

        return redirect()
            ->route('permintaans.index')
            ->with('success', 'Permintaan berhasil dihapus (soft delete).');
    }

    public function restore(int $id): RedirectResponse
    {
        $permintaan = Permintaan::onlyTrashed()->findOrFail($id);
        $this->authorize('kelola-master');

        $permintaan->restore();

        return redirect()
            ->route('permintaans.index')
            ->with('success', "Permintaan {$permintaan->kode_permintaan} berhasil dipulihkan.");
    }
}
