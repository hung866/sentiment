<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'product_id',
        'rating',
        'comment',
        'commenter_name',
        'source',
        'user_id',
        'is_spam',
        'spam_type',
        'spam_reason',
    ];

    protected $casts = [
        'is_spam' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function sellerReply()
    {
        return $this->hasOne(SellerReply::class);
    }
}
