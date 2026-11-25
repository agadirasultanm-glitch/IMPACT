<?php

namespace App\Http\Controllers\Api;

use App\Models\Pengumuman;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengumumanController extends BaseApiController
{
    /**
     * AD 7: Daftar pengumuman berstatus publikasi untuk Jamaah/Publik.
     */
    public function publicIndex(Request $request): JsonResponse
    {
        $pengumuman = Pengumuman::where('status', 'publikasi')
            ->orderByDesc('tanggal_publikasi')
            ->paginate($request->integer('per_page', 15));

        return $this->successResponse($pengumuman, 'Daftar pengumuman berhasil diambil.');
    }

    /**
     * AD 7: Detail pengumuman berstatus publikasi untuk Jamaah/Publik.
     */
    public function publicShow(int $id): JsonResponse
    {
        $pengumuman = Pengumuman::where('status', 'publikasi')->find($id);

        if (! $pengumuman) {
            return $this->errorResponse('Pengumuman tidak ditemukan atau belum dipublikasikan.', 404);
        }

        return $this->successResponse($pengumuman, 'Detail pengumuman berhasil diambil.');
    }

    /**
     * AD 17: Daftar seluruh pengumuman untuk Admin.
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $query = Pengumuman::with('user:id,name')->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        return $this->successResponse(
            $query->paginate($request->integer('per_page', 15)),
            'Daftar seluruh pengumuman berhasil diambil.'
        );
    }

    /**
     * AD 17: Admin menambah pengumuman.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'max:5120'],
            'status' => ['required', Rule::in(['draft', 'publikasi'])],
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('pengumuman', 'public');
        }

        $pengumuman = Pengumuman::create([
            'user_id' => $request->user()->id,
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'gambar' => $gambarPath,
            'status' => $validated['status'],
            'tanggal_publikasi' => $validated['status'] === 'publikasi' ? now() : null,
        ]);

        ActivityLogger::log($request->user()->id, 'Menambah pengumuman', 'pengumuman', $pengumuman->id);

        return $this->successResponse($pengumuman, 'Pengumuman berhasil ditambahkan.', 201);
    }

    /**
     * AD 17: Admin memperbarui pengumuman.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $pengumuman = Pengumuman::find($id);
        if (! $pengumuman) {
            return $this->errorResponse('Pengumuman tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'judul' => ['sometimes', 'required', 'string', 'max:255'],
            'isi' => ['sometimes', 'required', 'string'],
            'gambar' => ['nullable', 'image', 'max:5120'],
            'status' => ['sometimes', 'required', Rule::in(['draft', 'publikasi'])],
        ]);

        if ($request->hasFile('gambar')) {
            if ($pengumuman->gambar) {
                Storage::disk('public')->delete($pengumuman->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('pengumuman', 'public');
        }

        if (isset($validated['status'])) {
            $validated['tanggal_publikasi'] = $validated['status'] === 'publikasi'
                ? ($pengumuman->tanggal_publikasi ?? now())
                : null;
        }

        $pengumuman->update($validated);

        ActivityLogger::log($request->user()->id, 'Memperbarui pengumuman', 'pengumuman', $pengumuman->id);

        return $this->successResponse($pengumuman->fresh(), 'Pengumuman berhasil diperbarui.');
    }

    /**
     * AD 17: Admin menghapus pengumuman.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $pengumuman = Pengumuman::find($id);
        if (! $pengumuman) {
            return $this->errorResponse('Pengumuman tidak ditemukan.', 404);
        }

        if ($pengumuman->gambar) {
            Storage::disk('public')->delete($pengumuman->gambar);
        }

        $pengumuman->delete();

        ActivityLogger::log($request->user()->id, 'Menghapus pengumuman', 'pengumuman', $id);

        return $this->successResponse(null, 'Pengumuman berhasil dihapus.');
    }
}
