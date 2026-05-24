<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['product_id', 'shop_id', 'shop_name', 'user_id', 'name'];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function summaries()
    {
        return $this->hasMany(Summary::class);
    }

    public function productAiAnalysis()
    {
        return $this->hasOne(ProductAiAnalysis::class);
    }
}
