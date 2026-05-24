<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TikiCommentAnalysis extends Model
{
    protected $fillable = [
        'product_id',
        'comment_id',
        'sentiment',
        'confidence_score',
        'summary',
        'spam_score',
    ];

    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }
}
