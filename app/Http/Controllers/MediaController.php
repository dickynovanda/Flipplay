<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $media = Media::with('users')->when($request->search, fn ($q, $search) => $q->where('title', 'like', "%{$search}%"))->paginate(10);
        return MediaResource::collection($media);
    }

    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('poster')) {
            $data['poster_path'] = $request->file('poster')->store('media', 'public');
        }

        return (new MediaResource(Media::create($data)))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Media $media)
    {
        return new MediaResource($media->load('users'));
    }

    public function update(StoreMediaRequest $request, Media $media)
    {
        $data = $request->validated();
        if ($request->hasFile('poster')) {
            if ($media->poster_path) {
                Storage::disk('public')->delete($media->poster_path);
            }
            $data['poster_path'] = $request->file('poster')->store('media', 'public');
        }

        $media->update($data);
        return new MediaResource($media->fresh('users'));
    }

    public function destroy(Media $media)
    {
        if ($media->poster_path) {
            Storage::disk('public')->delete($media->poster_path);
        }
        $media->delete();
        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
