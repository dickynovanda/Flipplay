<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'episodes' => $this->episodes,
            'chapters' => $this->chapters,
            'poster_path' => $this->poster_path,
            'poster_url' => $this->poster_path ? Storage::disk('public')->url($this->poster_path) : null,
            'users' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
