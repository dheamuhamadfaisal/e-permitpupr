<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    /**
     * GET /api/berita
     * Public/Auth endpoint to view list of news/announcements.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Berita::with('penulis');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        $berita = $query->latest()->paginate($request->input('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Daftar berita & informasi berhasil diambil.',
            'data'    => $berita,
        ]);
    }

    /**
     * GET /api/berita/{id}
     */
    public function show(Berita $berita): JsonResponse
    {
        $berita->load('penulis');

        return response()->json([
            'success' => true,
            'message' => 'Detail berita berhasil diambil.',
            'data'    => ['berita' => $berita],
        ]);
    }

    /**
     * POST /api/operator/berita
     * Operator / Bagian Umum create news item.
     */
    public function store(Request $request): JsonResponse
    {
        $rules = [
            'kategori'  => 'required|in:informasi_terkini,berita',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'link_url'  => 'nullable|url|max:2048',
        ];

        if ($request->kategori === 'informasi_terkini') {
            $rules['judul'] = 'nullable|string|max:255';
            $rules['konten'] = 'nullable|string';
            $rules['ringkasan'] = 'nullable|string|max:500';
        } else {
            $rules['judul'] = 'required|string|max:255';
            $rules['konten'] = 'required|string';
            $rules['ringkasan'] = 'nullable|string|max:500';
        }

        $request->validate($rules);

        $path = null;
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('berita', 'public');
        }

        $berita = Berita::create([
            'judul'      => $request->judul ?? 'Banner ' . date('YmdHis'),
            'ringkasan'  => $request->kategori === 'informasi_terkini' ? null : ($request->ringkasan ?? mb_strimwidth(strip_tags($request->konten), 0, 150, '...')),
            'konten'     => $request->konten ?? '-',
            'kategori'   => $request->kategori,
            'gambar'     => $path,
            'link_url'   => $request->link_url,
            'penulis_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil diterbitkan.',
            'data'    => ['berita' => $berita->load('penulis')],
        ], 201);
    }

    /**
     * POST /api/operator/berita/{id} (or PUT)
     */
    public function update(Request $request, Berita $berita): JsonResponse
    {
        $rules = [
            'kategori'  => 'sometimes|required|in:informasi_terkini,berita',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'link_url'  => 'nullable|url|max:2048',
        ];

        // For update, we might not always have kategori in the request.
        // If it's provided, or based on the existing record:
        $kategori = $request->input('kategori', $berita->kategori);
        
        if ($kategori === 'informasi_terkini') {
            $rules['judul'] = 'nullable|string|max:255';
            $rules['konten'] = 'nullable|string';
            $rules['ringkasan'] = 'nullable|string|max:500';
        } else {
            $rules['judul'] = 'sometimes|required|string|max:255';
            $rules['konten'] = 'sometimes|required|string';
            $rules['ringkasan'] = 'nullable|string|max:500';
        }

        $request->validate($rules);

        if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $berita->gambar = $request->file('gambar')->store('berita', 'public');
        }

        if ($request->filled('judul'))     $berita->judul = $request->judul;
        if ($request->has('ringkasan'))   $berita->ringkasan = $request->ringkasan;
        if ($request->filled('konten'))    $berita->konten = $request->konten;
        if ($request->filled('kategori'))  $berita->kategori = $request->kategori;
        if ($request->has('link_url'))     $berita->link_url = $request->link_url;

        $berita->save();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil diperbarui.',
            'data'    => ['berita' => $berita->fresh('penulis')],
        ]);
    }

    /**
     * DELETE /api/operator/berita/{id}
     */
    public function destroy(Berita $berita): JsonResponse
    {
        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus.',
        ]);
    }
}
