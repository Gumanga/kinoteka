<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['movie_id', 'user_id', 'title', 'body'];

    public function getLabelAttribute()
    {
        return ['pending' => 'На модерации', 'approved' => 'Одобрен', 'rejected' => 'Отклонён'][$this->status];
    }

    protected $hidden = ['created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
