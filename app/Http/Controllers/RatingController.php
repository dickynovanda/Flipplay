<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRatingRequest;
use App\Http\Resources\RatingResource;
use App\Models\Media;
use App\Models\Rating;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function index(Request $request)
    {
        return RatingResource::collection(
            Rating::with('media')->where('user_id', $request->user('api')->id)->latest()->get()
        );
    }

    public function store(StoreRatingRequest $request, Media $media): JsonResponse
    {
        $userId = $request->user('api')->id;
        if (Rating::where(['user_id' => $userId, 'media_id' => $media->id])->exists()) {
            return response()->json(['message' => 'Anda sudah memberikan rating untuk media ini'], 409);
        }

        $rating = Rating::create(['user_id' => $userId, 'media_id' => $media->id, 'rating' => $request->integer('rating')]);
        return (new RatingResource($rating->load('media')))->response()->setStatusCode(201);
    }

    public function update(StoreRatingRequest $request, Rating $rating): RatingResource
    {
        abort_unless($rating->user_id === $request->user('api')->id, 403, 'Anda tidak memiliki akses ke rating ini');
        $rating->update(['rating' => $request->integer('rating')]);
        return new RatingResource($rating->fresh('media'));
    }

    public function destroy(Request $request, Rating $rating): JsonResponse
    {
        abort_unless($rating->user_id === $request->user('api')->id, 403, 'Anda tidak memiliki akses ke rating ini');
        $rating->delete();
        return response()->json(['message' => 'Rating berhasil dihapus']);
    }
}
