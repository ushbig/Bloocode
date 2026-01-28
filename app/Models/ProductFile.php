<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'path',
        'size',
        'type',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
