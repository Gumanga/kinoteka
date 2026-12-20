<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\MovieRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use Illuminate\Support\Facades\DB;

class FilmController
{
    public function save(MovieRequest $request, Movie $movie)
    {

        $data = $request->validated();
        DB::transaction(function () use ($movie, $data) {
            $movie->fill(collect($data)->except('genre_ids')->all())->save();
            if (isset($data['genre_ids'])) {
                $movie->genres()->sync($data['genre_ids']);
            }
        });

        return (new MovieResource($movie->fresh('genres')))->response()->setStatusCode($movie->wasRecentlyCreated ? 201 : 200);
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();

        return response()->noContent();
    }
}
