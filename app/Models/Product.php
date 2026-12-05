<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    // white list
    protected $fillable = ["name", "price", "sale_price", "image_path", "description", "user_id"];

    // black list
    // protected $guarded = ["created_at", "updated_at"];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
