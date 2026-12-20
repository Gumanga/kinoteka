<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    public function toArray($request): array
    {
        $user = $request->user('sanctum');

        return $this->resource->only(['id', 'slug', 'title', 'year', 'description', 'duration_min', 'director', 'country', 'original_title', 'trailer_url']) + [
            'poster' => asset($this->poster ?: 'images/logo.svg'),
            'genres' => $this->genres->pluck('name'),
            'rating' => ['avg' => (float) $this->rating_avg, 'count' => $this->rating_count],
            'my' => $this->when((bool) $user, fn () => ['score' => $user->ratings->firstWhere('movie_id', $this->id)?->score, 'is_favorite' => $user->favorites->contains($this->id)])];
    }
}
