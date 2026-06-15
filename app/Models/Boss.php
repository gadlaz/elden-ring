<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boss extends Model
{
    protected $fillable = ['region_id', 'user_id', 'name', 'health', 'runes', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function topLevelComments()
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id')->latest();
    }
}
