<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerReply extends Model
{
    protected $fillable = ['comment_id', 'reply_text'];

    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }
}
