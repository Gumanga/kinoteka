<?php

namespace App\Http\Controllers;

use App\Http\Requests\RatingRequest;
use App\Http\Requests\ReviewRequest;
use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommunityController
{
    private function result($data = null, $code = 200)
    {
        return request()->is('api/*') ? ($code === 204 ? response()->noContent() : response()->json(['data' => $data], $code)) : back()->with('notice', 'Изменения сохранены');
    }

    public function rating(RatingRequest $request, Movie $movie)
    {
        $score = $request->isMethod('delete') ? null : $request->validated()['score'];

        return DB::transaction(function () use ($request, $movie, $score) {
            $movie = Movie::lockForUpdate()->findOrFail($movie->id);
            $key = ['user_id' => $request->user()->id];
            if ($score) {
                $rating = $movie->ratings()->updateOrCreate($key, ['score' => $score]);
            } else {
                $movie->ratings()->where($key)->delete();
            }
            $movie->refreshRating();

            return $this->result($rating ?? null, $score ? 200 : 204);
        });
    }

    public function favorite(Request $request, Movie $movie)
    {
        $list = $request->user()->favorites();
        if ($request->isMethod('delete')) {
            $list->detach($movie);

            return $this->result(null, 204);
        }
        $list->syncWithoutDetaching([$movie->id]);

        return $this->result(['movie_id' => $movie->id], 201);
    }

    public function store(ReviewRequest $request, Movie $movie)
    {
        $review = $movie->reviews()->firstOrCreate(['user_id' => $request->user()->id], $request->validated());
        abort_unless($review->wasRecentlyCreated, 409, 'Отзыв уже существует');

        return $this->result($review->refresh(), 201);
    }

    public function edit(ReviewRequest $request, Review $review)
    {
        if ($request->isMethod('delete')) {
            $review->delete();

            return $this->result(null, 204);
        }

        $review->status = 'pending';
        $review->fill($request->validated())->save();

        return $this->result($review);
    }
}
