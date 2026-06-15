<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'body'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(ArticleComment::class);
    }

    public function topLevelComments()
    {
        return $this->hasMany(ArticleComment::class)
                    ->whereNull('parent_id')
                    ->latest();
    }

    public function likers()
    {
        return $this->belongsToMany(User::class, 'article_likes')->withTimestamps();
    }

    public function isLikedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->likers->contains($user->id);
    }
}
