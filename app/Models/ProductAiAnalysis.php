<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAiAnalysis extends Model
{
    protected $fillable = ['product_id', 'average_rating', 'summary', 'total_comments'];
}
