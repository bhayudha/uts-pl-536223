<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    private const MAX_FAVORITES = 3;

    public function index(Request $request): JsonResponse
    {
        $favorites = Favorite::with('buku')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json(['data' => $favorites], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'buku_id' => ['required', 'integer', 'exists:bukus,id'],
        ]);

        $userId = $request->user()->id;
        $bukuId = $validated['buku_id'];

        $alreadyFavorited = Favorite::where('user_id', $userId)
            ->where('buku_id', $bukuId)
            ->exists();

        if ($alreadyFavorited) {
            return response()->json([
                'message' => 'Buku sudah ada di daftar favorit Anda.',
            ], 422);
        }

        $currentCount = Favorite::where('user_id', $userId)->count();

        if ($currentCount >= self::MAX_FAVORITES) {
            return response()->json([
                'message' => 'Maksimal 3 buku favorit telah tercapai.',
            ], 422);
        }

        $favorite = Favorite::create([
            'user_id' => $userId,
            'buku_id' => $bukuId,
        ])->load('buku');

        return response()->json([
            'message' => 'Buku ditambahkan ke favorit.',
            'data' => $favorite,
        ], 201);
    }

    public function destroy(Request $request, int $bukuId): JsonResponse
    {
        $deleted = Favorite::where('user_id', $request->user()->id)
            ->where('buku_id', $bukuId)
            ->delete();

        if ($deleted === 0) {
            return response()->json([
                'message' => 'Buku tidak ditemukan di daftar favorit Anda.',
            ], 404);
        }

        return response()->json([
            'message' => 'Buku dihapus dari favorit.',
        ], 200);
    }
}
