<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /// Product => products
    /// SaleProduct => sale_products

    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    // white list
    protected $fillable = ["name", "price", "sale_price", "image_path", "description"];
    
    // black list
    // protected $guarded = ["created_at", "updated_at"];
}
