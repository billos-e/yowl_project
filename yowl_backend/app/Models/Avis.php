<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Avis extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'content',
        'site_url',
        'site_title',
        'site_image',
        'user_id',
        'parent_id'
    ];

    public function parent() : BelongsTo
    {
        return $this->belongsTo(Avis::class, 'parent_id');
    }

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function replies() : HasMany
    {
        return $this->hasMany(Avis::class, 'parent_id')->with('user', 'replies');
    }

    public function votes() : HasMany

    {
        return $this->hasMany(Vote::class);
    }
}
