<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'avis_id',
        'vote',
    ];

    public function user() :BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function avis() :BelongsTo

    {
        return $this->belongsTo(Avis::class);
    }
}
