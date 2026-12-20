<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'title', 'original_title', 'year', 'country', 'director', 'duration_min', 'description', 'poster', 'upload', 'trailer_url', 'rating_avg', 'rating_count'];

    public function setUploadAttribute($value)
    {
        if ($value) {
            $this->attributes['poster'] = 'storage/'.$value;
        }
    }

    public function getUploadAttribute()
    {
        return str_starts_with($this->poster ?? '', 'storage/') ? substr($this->poster, 8) : null;
    }

    public function setTitleAttribute(string $value): void
    {
        $this->attributes['title'] = $value;
        $this->attributes['title_search'] = mb_strtolower($value);
    }

    protected function casts(): array
    {
        return ['year' => 'integer', 'duration_min' => 'integer', 'rating_avg' => 'decimal:1', 'rating_count' => 'integer'];
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term !== null, fn (Builder $q) => $q->where('title_search', 'like', '%'.mb_strtolower($term).'%'));
    }

    use SoftDeletes;

    public function refreshRating()
    {
        $stats = $this->ratings()->selectRaw('count(*) as total, avg(score) as mean')->first();
        $this->update(['rating_count' => $stats->total, 'rating_avg' => round($stats->mean ?? 0, 1)]);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}
