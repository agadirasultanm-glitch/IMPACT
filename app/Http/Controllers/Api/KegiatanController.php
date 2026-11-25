<?php

namespace App\Http\Controllers\Api;

use App\Models\Kegiatan;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KegiatanController extends BaseApiController
{
    /**
     * AD 6: Daftar kegiatan berstatus publikasi untuk Jamaah/Publik.
     */
    public function publicIndex(Request $request): JsonResponse
    {
        $kegiatan = Kegiatan::where('status', 'publikasi')
            ->orderBy('tanggal_mulai')
            ->paginate($request->integer('per_page', 15));

        return $this->successResponse($kegiatan, 'Daftar kegiatan berhasil diambil.');
    }

    /**
     * AD 6: Detail kegiatan berstatus publikasi untuk Jamaah/Publik.
     */
    public function publicShow(int $id): JsonResponse
    {
        $kegiatan = Kegiatan::where('status', 'publikasi')->find($id);

        if (! $kegiatan) {
            return $this->errorResponse('Kegiatan tidak ditemukan atau belum dipublikasikan.', 404);
        }

        return $this->successResponse($kegiatan, 'Detail kegiatan berhasil diambil.');
    }

    /**
     * AD 5: Daftar seluruh kegiatan untuk Admin.
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $query = Kegiatan::with('user:id,name')->orderByDesc('tanggal_mulai');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $kegiatan = $query->paginate($request->integer('per_page', 15));

        return $this->successResponse($kegiatan, 'Daftar seluruh kegiatan berhasil diambil.');
    }

    /**
     * AD 5: Admin menambah kegiatan baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'lokasi' => ['required', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'max:5120'],
            'tautan_pendaftaran' => ['nullable', 'url', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'publikasi', 'selesai'])],
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('kegiatan', 'public');
        }

        $kegiatan = Kegiatan::create([
            'user_id' => $request->user()->id,
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'deskripsi' => $validated['deskripsi'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'lokasi' => $validated['lokasi'],
            'gambar' => $gambarPath,
            'tautan_pendaftaran' => $validated['tautan_pendaftaran'] ?? null,
            'status' => $validated['status'],
        ]);

        ActivityLogger::log($request->user()->id, 'Menambah kegiatan', 'kegiatan', $kegiatan->id);

        return $this->successResponse($kegiatan, 'Kegiatan berhasil ditambahkan.', 201);
    }

    /**
     * AD 5: Admin memperbarui kegiatan.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $kegiatan = Kegiatan::find($id);
        if (! $kegiatan) {
            return $this->errorResponse('Kegiatan tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'nama_kegiatan' => ['sometimes', 'required', 'string', 'max:255'],
            'deskripsi' => ['sometimes', 'required', 'string'],
            'tanggal_mulai' => ['sometimes', 'required', 'date'],
            'tanggal_selesai' => ['sometimes', 'required', 'date', 'after_or_equal:tanggal_mulai'],
            'lokasi' => ['sometimes', 'required', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'max:5120'],
            'tautan_pendaftaran' => ['nullable', 'url', 'max:255'],
            'status' => ['sometimes', 'required', Rule::in(['draft', 'publikasi', 'selesai'])],
        ]);

        if ($request->hasFile('gambar')) {
            if ($kegiatan->gambar) {
                Storage::disk('public')->delete($kegiatan->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('kegiatan', 'public');
        }

        $kegiatan->update($validated);

        ActivityLogger::log($request->user()->id, 'Memperbarui kegiatan', 'kegiatan', $kegiatan->id);

        return $this->successResponse($kegiatan->fresh(), 'Kegiatan berhasil diperbarui.');
    }

    /**
     * AD 5: Admin menghapus kegiatan.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $kegiatan = Kegiatan::find($id);
        if (! $kegiatan) {
            return $this->errorResponse('Kegiatan tidak ditemukan.', 404);
        }

        if ($kegiatan->gambar) {
            Storage::disk('public')->delete($kegiatan->gambar);
        }

        $kegiatan->delete();

        ActivityLogger::log($request->user()->id, 'Menghapus kegiatan', 'kegiatan', $id);

        return $this->successResponse(null, 'Kegiatan berhasil dihapus.');
    }
}
