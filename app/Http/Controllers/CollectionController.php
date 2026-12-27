<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class CollectionController extends Controller
{
    public function store(User $user, Media $media): JsonResponse
    {
        if ($user->media()->whereKey($media->id)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi user'], 409);
        }
        $user->media()->attach($media);
        return response()->json(['message' => 'Media berhasil ditambahkan ke koleksi'], 201);
    }

    public function destroy(User $user, Media $media): JsonResponse
    {
        if (!$user->media()->whereKey($media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi user'], 404);
        }
        $user->media()->detach($media);
        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }

    public function show(User $user): UserResource
    {
        return new UserResource($user->load('media'));
    }
}
