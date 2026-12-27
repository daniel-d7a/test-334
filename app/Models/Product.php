<?php

namespace App\Models;

use App\Observers\ProductObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([ProductObserver::class])]
class Product extends Model
{

    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    // white list
    protected $fillable = ["name", "original_price", "price", "sale_price", "image_path", "description", "user_id"];

    // black list
    // protected $guarded = ["created_at", "updated_at"];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    protected function imagePath(): Attribute
    {
        return Attribute::make(
            get: function (?string $value) {
                if (isset($value)) {
                    if (str($value)->startsWith("http")) {
                        return $value;
                    } else {
                        return asset("storage/" . $value);
                    }
                } else {
                    return "";
                }
            }
        );
    }
}
